<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(protected CouponService $couponService) {}

    public function getOrCreateCart(?User $user = null): Cart
    {
        $sessionId = session()->getId();

        if ($user) {
            $cart = Cart::firstOrCreate(
                ['user_id' => $user->id],
                ['session_id' => $sessionId]
            );

            return $cart->load('items.product.images', 'items.product.taxRate', 'items.variant', 'coupon');
        }

        $cart = Cart::firstOrCreate(
            ['session_id' => $sessionId, 'user_id' => null]
        );

        return $cart->load('items.product.images', 'items.product.taxRate', 'items.variant', 'coupon');
    }

    public function mergeGuestCartIntoUser(string $guestSessionId, User $user): void
    {
        $guestCart = Cart::with('items')->where('session_id', $guestSessionId)->whereNull('user_id')->first();
        if (!$guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($guestCart, $user) {
            $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

            foreach ($guestCart->items as $guestItem) {
                $existing = CartItem::where('cart_id', $userCart->id)
                    ->where('product_id', $guestItem->product_id)
                    ->where('product_variant_id', $guestItem->product_variant_id)
                    ->first();

                if ($existing) {
                    $existing->quantity += $guestItem->quantity;
                    $existing->save();
                } else {
                    $userCart->items()->create([
                        'product_id' => $guestItem->product_id,
                        'product_variant_id' => $guestItem->product_variant_id,
                        'quantity' => $guestItem->quantity,
                        'unit_price' => $guestItem->unit_price,
                    ]);
                }
            }

            if (!$userCart->coupon_id && $guestCart->coupon_id) {
                $userCart->update([
                    'coupon_id' => $guestCart->coupon_id,
                    'coupon_code' => $guestCart->coupon_code,
                ]);
            }

            $guestCart->delete();
        });
    }

    public function addItem(Cart $cart, Product $product, int $quantity = 1, ?ProductVariant $variant = null): CartItem
    {
        if ($product->status !== 'active') {
            throw ValidationException::withMessages(['product' => 'This product is currently unavailable.']);
        }

        if ($product->has_variants && !$variant) {
            $variant = $product->activeVariants()->first();
        }

        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        $newQty = ($existing?->quantity ?? 0) + max(1, $quantity);
        if ($newQty > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} unit(s) available in stock.",
            ]);
        }

        $unitPrice = $variant ? $variant->effective_price : $product->effective_price;

        if ($existing) {
            $existing->update([
                'quantity' => $newQty,
                'unit_price' => $unitPrice,
            ]);

            return $existing;
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'quantity' => $newQty,
            'unit_price' => $unitPrice,
        ]);
    }

    public function updateItemQuantity(Cart $cart, CartItem $item, int $quantity): void
    {
        if ((int) $item->cart_id !== (int) $cart->id) {
            abort(403);
        }

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $availableStock = $item->variant ? $item->variant->stock_quantity : ($item->product?->stock_quantity ?? 0);
        if ($quantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} unit(s) available in stock.",
            ]);
        }

        $item->update([
            'quantity' => $quantity,
            'unit_price' => $item->current_unit_price,
        ]);
    }

    public function removeItem(Cart $cart, CartItem $item): void
    {
        if ((int) $item->cart_id !== (int) $cart->id) {
            abort(403);
        }
        $item->delete();
    }

    public function applyCoupon(Cart $cart, string $code, ?User $user = null): array
    {
        $result = $this->couponService->validateAndCalculate($code, $cart, $user);

        $cart->update([
            'coupon_id' => $result['coupon']->id,
            'coupon_code' => $result['coupon']->code,
        ]);

        return $result;
    }

    public function removeCoupon(Cart $cart): void
    {
        $cart->update([
            'coupon_id' => null,
            'coupon_code' => null,
        ]);
    }

    public function calculateTotals(
        Cart $cart,
        ?ShippingMethod $shippingMethod = null,
        string $paymentMethod = 'razorpay',
        ?User $user = null
    ): array {
        $cart->loadMissing('items.product.taxRate', 'items.variant', 'coupon');

        $subtotal = '0.00';
        $taxTotal = '0.00';
        $cgstTotal = '0.00';
        $sgstTotal = '0.00';

        foreach ($cart->items as $item) {
            $line = $item->line_total;
            $subtotal = bcadd($subtotal, $line, 2);
        }

        $discount = '0.00';
        if ($cart->coupon_code && bccomp($subtotal, '0.00', 2) > 0) {
            try {
                $couponResult = $this->couponService->validateAndCalculate($cart->coupon_code, $cart, $user);
                $discount = $couponResult['discount'];
            } catch (ValidationException) {
                $this->removeCoupon($cart);
            }
        }

        $taxableAfterDiscount = bcsub($subtotal, $discount, 2);
        if (bccomp($taxableAfterDiscount, '0.00', 2) < 0) {
            $taxableAfterDiscount = '0.00';
        }

        // Compute tax proportionally per item after discount
        if (bccomp($subtotal, '0.00', 2) > 0 && bccomp($taxableAfterDiscount, '0.00', 2) > 0) {
            foreach ($cart->items as $item) {
                $line = $item->line_total;
                $ratio = bcdiv($line, $subtotal, 6);
                $discountedLine = bcmul($taxableAfterDiscount, $ratio, 2);
                $rate = (string) ($item->product?->taxRate?->rate ?? 18.00);
                $itemTax = bcdiv(bcmul($discountedLine, $rate, 4), '100', 2);
                $taxTotal = bcadd($taxTotal, $itemTax, 2);
            }
            $cgstTotal = bcdiv($taxTotal, '2', 2);
            $sgstTotal = bcsub($taxTotal, $cgstTotal, 2);
        }

        if (!$shippingMethod) {
            $shippingMethod = ShippingMethod::active()->first();
        }

        $shipping = '0.00';
        if ($shippingMethod && bccomp($subtotal, '0.00', 2) > 0) {
            $shipping = $shippingMethod->calculateShippingForSubtotal($subtotal);
        }

        $codFee = '0.00';
        if ($paymentMethod === 'cod' && bccomp($subtotal, '0.00', 2) > 0) {
            $configuredFee = (float) Setting::getValue('cod_fee', config('shopnova.cod.fee', 49));
            $codFee = number_format($configuredFee, 2, '.', '');
        }

        $grandTotal = bcadd($taxableAfterDiscount, $taxTotal, 2);
        $grandTotal = bcadd($grandTotal, $shipping, 2);
        $grandTotal = bcadd($grandTotal, $codFee, 2);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $taxTotal,
            'tax_breakdown' => [
                'cgst' => $cgstTotal,
                'sgst' => $sgstTotal,
                'igst' => '0.00',
            ],
            'shipping' => $shipping,
            'cod_fee' => $codFee,
            'total' => $grandTotal,
            'shipping_method' => $shippingMethod,
            'coupon_code' => $cart->coupon_code,
        ];
    }
}
