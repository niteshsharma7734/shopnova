<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCouponTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_calculations_stock_validation_and_coupon_application(): void
    {
        TaxRate::create(['name' => 'GST 18%', 'code' => 'GST18', 'rate' => 18, 'cgst_rate' => 9, 'sgst_rate' => 9, 'igst_rate' => 18, 'is_default' => true, 'is_active' => true]);
        ShippingMethod::create(['name' => 'Standard', 'code' => 'std', 'rate' => 50, 'free_shipping_threshold' => 5000, 'estimated_min_days' => 2, 'estimated_max_days' => 5, 'is_active' => true]);

        $user = User::factory()->create();
        $product = Product::factory()->create([
            'regular_price' => 2500,
            'sale_price' => 2000,
            'stock_quantity' => 3,
            'stock_status' => 'in_stock',
        ]);

        Coupon::create([
            'code' => 'NOVA10',
            'name' => '10% Off',
            'type' => 'percentage',
            'value' => 10,
            'min_cart_value' => 1500,
            'max_discount' => 500,
            'is_active' => true,
        ]);

        // Stock validation blocks exceeding available stock
        $this->actingAs($user)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 5,
        ])->assertSessionHasErrors('quantity');

        // Add valid quantity (2 × 2000 = 4000)
        $this->actingAs($user)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->actingAs($user)->post('/cart/coupon', ['coupon_code' => 'NOVA10'])
            ->assertRedirect();

        // Subtotal 4000, 10% discount = 400, taxable = 3600, GST 18% = 648, shipping = 50 (since subtotal 4000 < 5000) => Total = 4298.00
        $this->actingAs($user)->get('/cart')
            ->assertOk()
            ->assertSee('4,000.00')
            ->assertSee('400.00')
            ->assertSee('648.00')
            ->assertSee('4,298.00');
    }

    public function test_guest_cart_merges_upon_login(): void
    {
        $product = Product::factory()->create([
            'regular_price' => 1500,
            'sale_price' => 1200,
            'stock_quantity' => 10,
        ]);

        $user = User::factory()->create(['password' => bcrypt('Password@123')]);

        $resp = $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);
        $sessionCookieName = config('session.cookie');
        $cookieVal = $resp->getCookie($sessionCookieName, false)?->getValue();

        $loginReq = $cookieVal ? $this->withUnencryptedCookie($sessionCookieName, $cookieVal) : $this;
        $loginReq->post('/login', ['email' => $user->email, 'password' => 'Password@123'])
            ->assertRedirect('/account');

        $userCart = Cart::where('user_id', $user->id)->first();
        $this->assertNotNull($userCart);
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $userCart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }
}
