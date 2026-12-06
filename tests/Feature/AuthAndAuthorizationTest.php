<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Kavya Rao',
            'email' => 'kavya@example.com',
            'phone' => '9876543210',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
        ]);

        $response->assertRedirect('/account');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'kavya@example.com', 'is_admin' => false]);

        $this->post('/logout');
        $this->assertGuest();

        $loginResp = $this->post('/login', [
            'email' => 'kavya@example.com',
            'password' => 'Secret@123',
        ]);
        $loginResp->assertRedirect('/account');
        $this->assertAuthenticated();
    }

    public function test_customer_cannot_access_another_customers_order_or_address(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $address = Address::factory()->create(['user_id' => $owner->id]);
        $order = Order::create([
            'order_number' => 'SN-2026-AUTH01',
            'user_id' => $owner->id,
            'status' => 'confirmed',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'subtotal' => 1000,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'cod_fee' => 49,
            'tax_amount' => 180,
            'total' => 1229,
            'currency' => 'INR',
            'shipping_name' => $owner->name,
            'shipping_email' => $owner->email,
            'shipping_phone' => '9876543210',
            'shipping_address_line_1' => '10 MG Road',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_pin_code' => '560001',
            'shipping_country' => 'India',
        ]);

        $this->actingAs($intruder)->get("/account/orders/{$order->id}")->assertForbidden();
        $this->actingAs($intruder)->get("/account/orders/{$order->id}/invoice")->assertForbidden();
        $this->actingAs($intruder)->delete("/account/addresses/{$address->id}")->assertForbidden();
    }

    public function test_non_admin_cannot_access_admin_panel_and_rbac_enforced(): void
    {
        $this->seed(RbacSeeder::class);

        $customer = User::where('email', 'customer@shopnova.in')->firstOrFail();
        $this->actingAs($customer)->get('/admin')->assertRedirect('/admin/login');

        $editor = User::factory()->admin()->create();
        $editorRole = \App\Models\Role::where('slug', 'content-editor')->firstOrFail();
        $editor->roles()->sync([$editorRole->id]);

        $this->actingAs($editor)->get('/admin/banners')->assertOk();
        $this->actingAs($editor)->get('/admin/staff')->assertForbidden();
    }
}
