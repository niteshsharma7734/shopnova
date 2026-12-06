<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\OrderDemoSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\StorefrontSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed([RbacSeeder::class, CatalogSeeder::class, StorefrontSeeder::class, OrderDemoSeeder::class]);

        $this->get('/')->assertStatus(200)->assertSee('SHOPNOVA')->assertDontSee('.svg');

        foreach ([
            '/shop', '/categories', '/deals', '/new-arrivals', '/best-sellers',
            '/about', '/contact', '/faq', '/blog', '/privacy-policy', '/terms',
            '/shipping-policy', '/return-policy', '/cancellation-policy',
            '/sitemap.xml', '/robots.txt', '/cart', '/login', '/register',
            '/category/electronics', '/brand/novatech', '/product/novapulse-anc-wireless-headphones',
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }

        $customer = User::where('email', 'customer@shopnova.in')->firstOrFail();
        foreach ([
            '/account', '/account/profile', '/account/addresses',
            '/account/orders', '/account/wishlist', '/account/reviews', '/account/returns',
        ] as $url) {
            $this->actingAs($customer)->get($url)->assertStatus(200);
        }

        $admin = User::where('email', 'admin@shopnova.in')->firstOrFail();
        foreach ([
            '/admin', '/admin/analytics', '/admin/products', '/admin/products/create',
            '/admin/categories', '/admin/categories/create', '/admin/brands',
            '/admin/inventory', '/admin/orders', '/admin/payments', '/admin/returns',
            '/admin/coupons', '/admin/customers', '/admin/banners', '/admin/reviews',
            '/admin/blogs', '/admin/pages', '/admin/messages', '/admin/subscribers',
            '/admin/staff', '/admin/settings', '/admin/profile',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }
}
