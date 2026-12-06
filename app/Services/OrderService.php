<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected CartService $cartService,
        protected CouponService $couponService,
    ) {}

    public function placeOrder(Cart $cart, array $checkoutData, ?User $user = null): Order
    {
        if ($cart->items()->count() === 0) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        $paymentMethod = $checkoutData['payment_method'];
        $shippingMethod = ShippingMethod::active()->find($checkoutData['shipping_method_id'] ?? null)
            ?? ShippingMethod::active()->first();

        if ($shippingMethod && !$shippingMethod->isServiceableForPin($checkoutData['pin_code'] ?? null)) {
            throw ValidationException::withMessages([
                'pin_code' => "Selected shipping method is not serviceable for PIN {$checkoutData['pin_code']}.",
            ]);
        }

        return DB::transaction(function () use ($cart, $checkoutData, $paymentMethod, $shippingMethod, $user) {
            $cart->load('items.product.taxRate', 'items.variant');

            // Revalidate stock and price with row-level locks
            foreach ($cart->items as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if (!$product || $product->status !== 'active') {
                    throw ValidationException::withMessages([
                        'cart' => "{$item->product?->name} is no longer available.",
                    ]);
                }

                if ($item->product_variant_id) {
                    $variant = ProductVariant::where('id', $item->product_variant_id)->lockForUpdate()->first();
                    if (!$variant || !$variant->is_active || $variant->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Insufficient stock for {$product->name} ({$variant?->name}).",
                        ]);
                    }
                    $item->unit_price = $variant->effective_price;
                } else {
                    if ($product->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Insufficient stock for {$product->name}.",
                        ]);
                    }
                    $item->unit_price = $product->effective_price;
                }
                $item->save();
            }

            $totals = $this->cartService->calculateTotals($cart, $shippingMethod, $paymentMethod, $user);

            if ($paymentMethod === 'cod') {
                $codEnabled = (bool) Setting::getValue('cod_enabled', config('shopnova.cod.enabled', true));
                $codMax = (string) Setting::getValue('cod_max_order', config('shopnova.cod.max_order', 25000));
                if (!$codEnabled) {
                    throw ValidationException::withMessages(['payment_method' => 'Cash on Delivery is currently disabled.']);
                }
                if (bccomp($totals['total'], $codMax, 2) > 0) {
                    throw ValidationException::withMessages(['payment_method' => "Cash on Delivery is only available on orders up to ₹{$codMax}."]);
                }
            }

            $orderNumber = 'SN-'.date('Y').'-'.strtoupper(Str::random(6));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = 'SN-'.date('Y').'-'.strtoupper(Str::random(6));
            }

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user?->id,
                'guest_email' => $user ? null : $checkoutData['email'],
                'status' => $paymentMethod === 'cod' ? 'confirmed' : 'pending',
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount'],
                'coupon_code' => $totals['coupon_code'],
                'shipping_amount' => $totals['shipping'],
                'cod_fee' => $totals['cod_fee'],
                'tax_amount' => $totals['tax'],
                'tax_breakdown' => $totals['tax_breakdown'],
                'total' => $totals['total'],
                'currency' => 'INR',
                'shipping_name' => $checkoutData['full_name'],
                'shipping_email' => $checkoutData['email'],
                'shipping_phone' => $checkoutData['phone'],
                'shipping_address_line_1' => $checkoutData['address_line_1'],
                'shipping_address_line_2' => $checkoutData['address_line_2'] ?? null,
                'shipping_city' => $checkoutData['city'],
                'shipping_state' => $checkoutData['state'],
                'shipping_pin_code' => $checkoutData['pin_code'],
                'shipping_country' => $checkoutData['country'] ?? 'India',
                'shipping_method_id' => $shippingMethod?->id,
                'shipping_method_name' => $shippingMethod?->name ?? 'Standard Delivery',
                'estimated_delivery_date' => now()->addDays($shippingMethod?->estimated_max_days ?? 5)->toDateString(),
                'notes' => $checkoutData['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $product = Product::find($item->product_id);
                $variant = $item->product_variant_id ? ProductVariant::find($item->product_variant_id) : null;
                $unitPrice = $variant ? $variant->effective_price : $product->effective_price;
                $lineTotal = bcmul($unitPrice, (string) $item->quantity, 2);
                $taxRate = (string) ($product->taxRate?->rate ?? 18.00);
                $itemTax = bcdiv(bcmul($lineTotal, $taxRate, 4), '100', 2);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_name' => $variant?->name,
                    'sku' => $variant?->sku ?? $product->sku,
                    'image' => $variant?->image ?? $product->images()->first()?->path,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'line_total' => $lineTotal,
                ]);

                // Reserve / deduct stock
                if ($variant) {
                    $variant->decrement('stock_quantity', $item->quantity);
                    $product->syncStockStatus();
                } else {
                    $product->decrement('stock_quantity', $item->quantity);
                    $product->syncStockStatus();
                }
                $product->increment('sales_count', $item->quantity);
            }

            if ($cart->coupon_id && bccomp($totals['discount'], '0.00', 2) > 0) {
                $coupon = Coupon::lockForUpdate()->find($cart->coupon_id);
                if ($coupon) {
                    $coupon->increment('used_count');
                    CouponUsage::create([
                        'coupon_id' => $coupon->id,
                        'user_id' => $user?->id,
                        'order_id' => $order->id,
                        'discount_amount' => $totals['discount'],
                    ]);
                }
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => $order->status,
                'comment' => $paymentMethod === 'cod'
                    ? 'COD order confirmed and queued for packing.'
                    : 'Order created; awaiting Razorpay payment verification.',
                'changed_by' => $user?->id,
            ]);

            if ($paymentMethod === 'cod') {
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'cod',
                    'gateway' => 'cod',
                    'amount' => $order->total,
                    'currency' => 'INR',
                    'status' => 'pending',
                ]);

                if ($user) {
                    $user->notify(new OrderStatusUpdatedNotification(
                        $order,
                        'Order Confirmed (Cash on Delivery)',
                        'Pay ₹'.number_format((float) $order->total, 2).' upon delivery.'
                    ));
                }
            }

            // Clear cart
            $cart->items()->delete();
            $cart->update(['coupon_id' => null, 'coupon_code' => null]);

            return $order->load('items', 'payments');
        });
    }

    public function updateStatus(Order $order, string $newStatus, ?string $comment = null, ?int $changedBy = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $comment, $changedBy) {
            $locked = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->status;

            if ($oldStatus === $newStatus) {
                return $locked;
            }

            if ($newStatus === 'cancelled' && !in_array($oldStatus, ['cancelled', 'refunded'], true)) {
                $this->restoreOrderStock($locked);
                $locked->cancelled_at = now();
                $locked->cancellation_reason = $comment ?? $locked->cancellation_reason;
            }

            if ($newStatus === 'delivered') {
                $locked->delivered_at = now();
                if ($locked->payment_method === 'cod' && $locked->payment_status === 'pending') {
                    $locked->payment_status = 'paid';
                    $locked->payments()->where('payment_method', 'cod')->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                }
            }

            $locked->status = $newStatus;
            $locked->save();

            OrderStatusHistory::create([
                'order_id' => $locked->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'comment' => $comment ?? "Status updated to {$locked->status_label}.",
                'changed_by' => $changedBy,
            ]);

            if ($locked->user) {
                $locked->user->notify(new OrderStatusUpdatedNotification(
                    $locked,
                    'Order Status Updated',
                    $comment
                ));
            }

            return $locked;
        });
    }

    public function restoreOrderStock(Order $order): void
    {
        $order->loadMissing('items');
        foreach ($order->items as $item) {
            if ($item->product_variant_id) {
                $variant = ProductVariant::lockForUpdate()->find($item->product_variant_id);
                if ($variant) {
                    $variant->increment('stock_quantity', $item->quantity);
                }
            }
            if ($item->product_id) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    if (!$item->product_variant_id) {
                        $product->increment('stock_quantity', $item->quantity);
                    }
                    $product->syncStockStatus();
                }
            }
        }
    }
}
