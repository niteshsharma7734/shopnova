<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\TaxRate;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutRazorpayAndOrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setupCatalog(): array
    {
        $this->seed(RbacSeeder::class);
        $tax = TaxRate::create(['name' => 'GST 18%', 'code' => 'GST18', 'rate' => 18, 'cgst_rate' => 9, 'sgst_rate' => 9, 'igst_rate' => 18, 'is_default' => true, 'is_active' => true]);
        $shipping = ShippingMethod::create(['name' => 'Standard', 'code' => 'std', 'rate' => 0, 'free_shipping_threshold' => 0, 'estimated_min_days' => 2, 'estimated_max_days' => 5, 'is_active' => true]);
        $product = Product::factory()->create([
            'tax_rate_id' => $tax->id,
            'regular_price' => 2000,
            'sale_price' => 1500,
            'stock_quantity' => 10,
        ]);

        return [$product, $shipping];
    }

    public function test_cod_checkout_order_status_invoice_and_cancellation_restores_stock(): void
    {
        [$product, $shipping] = $this->setupCatalog();
        $customer = User::where('email', 'customer@shopnova.in')->firstOrFail();

        $this->actingAs($customer)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $resp = $this->actingAs($customer)->postJson('/checkout/place-order', [
            'full_name' => 'Rohan Verma',
            'email' => 'customer@shopnova.in',
            'phone' => '9811223344',
            'address_line_1' => '18 Indiranagar',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pin_code' => '560038',
            'shipping_method_id' => $shipping->id,
            'payment_method' => 'cod',
        ]);

        $resp->assertOk()->assertJson(['payment_method' => 'cod']);
        $orderNumber = $resp->json('order_number');
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $this->assertEquals(8, $product->fresh()->stock_quantity);
        $this->assertEquals('confirmed', $order->status);
        $this->assertEquals('pending', $order->payment_status);

        // Invoice PDF downloads cleanly
        $invoiceResp = $this->actingAs($customer)->get("/account/orders/{$order->id}/invoice");
        $invoiceResp->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $invoiceResp->headers->get('content-type'));

        // Customer cancels order and stock is restored
        $this->actingAs($customer)->post("/account/orders/{$order->id}/cancel", ['reason' => 'Changed mind'])
            ->assertRedirect();

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(10, $product->fresh()->stock_quantity);
    }

    public function test_razorpay_signature_verification_and_idempotent_webhook_processing(): void
    {
        [$product, $shipping] = $this->setupCatalog();
        $customer = User::where('email', 'customer@shopnova.in')->firstOrFail();

        $this->actingAs($customer)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $resp = $this->actingAs($customer)->postJson('/checkout/place-order', [
            'full_name' => 'Rohan Verma',
            'email' => 'customer@shopnova.in',
            'phone' => '9811223344',
            'address_line_1' => '18 Indiranagar',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pin_code' => '560038',
            'shipping_method_id' => $shipping->id,
            'payment_method' => 'razorpay',
        ]);

        $resp->assertOk()->assertJson(['payment_method' => 'razorpay']);
        $orderNumber = $resp->json('order_number');
        $gatewayOrderId = $resp->json('razorpay.order_id');

        // Tampered signature must fail
        $this->actingAs($customer)->postJson('/checkout/razorpay/verify', [
            'order_number' => $orderNumber,
            'razorpay_order_id' => $gatewayOrderId,
            'razorpay_payment_id' => 'pay_fake_123',
            'razorpay_signature' => 'invalid_sig',
        ])->assertStatus(422);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $this->assertEquals('failed', $order->payment_status);

        // Valid signature succeeds
        $paymentId = 'pay_valid_999';
        $validSig = hash_hmac('sha256', $gatewayOrderId.'|'.$paymentId, (string) config('services.razorpay.secret'));

        $this->actingAs($customer)->postJson('/checkout/razorpay/verify', [
            'order_number' => $orderNumber,
            'razorpay_order_id' => $gatewayOrderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $validSig,
        ])->assertOk()->assertJson(['verified' => true]);

        $this->assertEquals('paid', $order->fresh()->payment_status);
        $this->assertEquals('confirmed', $order->fresh()->status);

        // Webhook with same event / payment must be idempotent and not create duplicate payments
        $webhookBody = json_encode([
            'event' => 'payment.captured',
            'event_id' => 'evt_unique_1001',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => $paymentId,
                        'order_id' => $gatewayOrderId,
                    ],
                ],
            ],
        ]);
        $whSig = hash_hmac('sha256', $webhookBody, (string) config('services.razorpay.webhook_secret'));

        $this->call('POST', '/webhooks/razorpay', [], [], [], [
            'HTTP_X-Razorpay-Signature' => $whSig,
            'HTTP_X-Razorpay-Event-Id' => 'evt_unique_1001',
            'CONTENT_TYPE' => 'application/json',
        ], $webhookBody)->assertOk();

        // Send duplicate webhook again
        $this->call('POST', '/webhooks/razorpay', [], [], [], [
            'HTTP_X-Razorpay-Signature' => $whSig,
            'HTTP_X-Razorpay-Event-Id' => 'evt_unique_1001',
            'CONTENT_TYPE' => 'application/json',
        ], $webhookBody)->assertOk();

        $this->assertEquals(1, Payment::where('order_id', $order->id)->count());
    }
}
