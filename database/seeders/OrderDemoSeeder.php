<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $customer = User::where('email', 'customer@shopnova.in')->first();
        $secondCustomer = User::where('email', 'ananya@shopnova.in')->first();
        $products = Product::with('images')->take(6)->get();
        $standardShipping = ShippingMethod::where('code', 'standard')->first();

        if (!$customer || $products->count() < 4) {
            return;
        }

        $samples = [
            [
                'user' => $customer,
                'number' => 'SN-2026-10001',
                'status' => 'delivered',
                'method' => 'razorpay',
                'pay_status' => 'paid',
                'days_ago' => 14,
                'product' => $products[0],
                'qty' => 1,
            ],
            [
                'user' => $secondCustomer ?? $customer,
                'number' => 'SN-2026-10002',
                'status' => 'shipped',
                'method' => 'razorpay',
                'pay_status' => 'paid',
                'days_ago' => 3,
                'product' => $products[1],
                'qty' => 1,
            ],
            [
                'user' => $customer,
                'number' => 'SN-2026-10003',
                'status' => 'processing',
                'method' => 'cod',
                'pay_status' => 'pending',
                'days_ago' => 1,
                'product' => $products[3],
                'qty' => 2,
            ],
        ];

        foreach ($samples as $idx => $s) {
            $product = $s['product'];
            $unitPrice = (float) $product->effective_price;
            $subtotal = round($unitPrice * $s['qty'], 2);
            $tax = round($subtotal * 0.18, 2);
            $codFee = $s['method'] === 'cod' ? 49.00 : 0.00;
            $total = round($subtotal + $tax + $codFee, 2);
            $createdAt = now()->subDays($s['days_ago']);

            $order = Order::create([
                'order_number' => $s['number'],
                'user_id' => $s['user']->id,
                'status' => $s['status'],
                'payment_method' => $s['method'],
                'payment_status' => $s['pay_status'],
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'cod_fee' => $codFee,
                'tax_amount' => $tax,
                'tax_breakdown' => [
                    'cgst' => round($tax / 2, 2),
                    'sgst' => round($tax / 2, 2),
                    'igst' => 0,
                ],
                'total' => $total,
                'currency' => 'INR',
                'shipping_name' => $s['user']->name,
                'shipping_email' => $s['user']->email,
                'shipping_phone' => $s['user']->phone ?? '9811223344',
                'shipping_address_line_1' => '18 Indiranagar 100 Feet Road',
                'shipping_city' => 'Bengaluru',
                'shipping_state' => 'Karnataka',
                'shipping_pin_code' => '560038',
                'shipping_country' => 'India',
                'shipping_method_id' => $standardShipping?->id,
                'shipping_method_name' => $standardShipping?->name ?? 'Standard Delivery',
                'estimated_delivery_date' => $createdAt->copy()->addDays(4),
                'delivered_at' => $s['status'] === 'delivered' ? $createdAt->copy()->addDays(3) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'sku' => $product->sku,
                'image' => $product->images->first()?->path,
                'quantity' => $s['qty'],
                'unit_price' => $unitPrice,
                'tax_rate' => 18.00,
                'tax_amount' => $tax,
                'line_total' => $subtotal,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'pending',
                'comment' => 'Order placed by customer.',
            ]);

            if ($s['status'] !== 'pending') {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'from_status' => 'pending',
                    'to_status' => $s['status'],
                    'comment' => 'Order progressed to '.str_replace('_', ' ', $s['status']).'.',
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $s['method'],
                'gateway' => $s['method'] === 'razorpay' ? 'razorpay' : 'cod',
                'gateway_order_id' => $s['method'] === 'razorpay' ? 'order_demo_'.($idx + 1001) : null,
                'gateway_payment_id' => $s['method'] === 'razorpay' ? 'pay_demo_'.($idx + 1001) : null,
                'amount' => $total,
                'currency' => 'INR',
                'status' => $s['pay_status'],
                'paid_at' => $s['pay_status'] === 'paid' ? $createdAt : null,
            ]);

            if (in_array($s['status'], ['shipped', 'delivered'], true)) {
                Shipment::create([
                    'order_id' => $order->id,
                    'carrier' => 'BlueDart Express',
                    'tracking_number' => 'BD'.str_pad((string) (8800100 + $idx), 9, '0', STR_PAD_LEFT),
                    'status' => $s['status'] === 'delivered' ? 'delivered' : 'in_transit',
                    'shipped_at' => $createdAt->copy()->addDay(),
                    'estimated_delivery_at' => $createdAt->copy()->addDays(4),
                    'delivered_at' => $s['status'] === 'delivered' ? $createdAt->copy()->addDays(3) : null,
                ]);
            }

            if ($s['status'] === 'delivered') {
                OrderReturn::create([
                    'return_number' => 'RET-2026-0001',
                    'order_id' => $order->id,
                    'user_id' => $s['user']->id,
                    'reason' => 'Color exchange inquiry',
                    'details' => 'Checking if Nova Purple variant is available for swap.',
                    'status' => 'requested',
                    'refund_amount' => $total,
                ]);
            }
        }
    }
}
