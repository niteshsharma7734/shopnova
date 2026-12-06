<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogAndAdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category_product_and_upload_image(): void
    {
        Storage::fake('public');
        $this->seed(RbacSeeder::class);
        $admin = User::where('email', 'admin@shopnova.in')->firstOrFail();

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Smart Wearables',
            'description' => 'Watches and trackers',
            'status' => 1,
        ])->assertRedirect('/admin/categories');

        $category = Category::where('name', 'Smart Wearables')->firstOrFail();

        $brand = Brand::factory()->create(['name' => 'NovaWear']);
        $fakeImg = UploadedFile::fake()->create('watch.jpg', 120, 'image/jpeg');

        $liveUrl = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80';
        $resp = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'NovaWatch Series X',
            'sku' => 'NW-SX-01',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'regular_price' => 5999,
            'sale_price' => 4499,
            'cost_price' => 2500,
            'stock_quantity' => 20,
            'status' => 'active',
            'images' => [$fakeImg],
            'image_urls' => $liveUrl,
        ]);

        $product = Product::where('sku', 'NW-SX-01')->firstOrFail();
        $resp->assertRedirect("/admin/products/{$product->id}/edit");
        $this->assertEquals(2, $product->images()->count());
        Storage::disk('public')->assertExists($product->images()->first()->path);
        $this->assertEquals($liveUrl, $product->images()->skip(1)->first()->url);

        // Cost price must never leak in serialized customer output
        $json = $product->toArray();
        $this->assertArrayNotHasKey('cost_price', $json);
    }

    public function test_shop_search_autocomplete_and_filters_work(): void
    {
        $cat1 = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);
        $cat2 = Category::factory()->create(['name' => 'Apparel', 'slug' => 'apparel']);

        Product::factory()->create([
            'category_id' => $cat1->id,
            'name' => 'HyperSound ANC Headset',
            'regular_price' => 4999,
            'sale_price' => 3499,
            'rating_avg' => 4.8,
            'stock_quantity' => 10,
            'stock_status' => 'in_stock',
        ]);

        Product::factory()->create([
            'category_id' => $cat2->id,
            'name' => 'Cotton Polo Tee',
            'regular_price' => 999,
            'sale_price' => 799,
            'rating_avg' => 3.5,
            'stock_quantity' => 0,
            'stock_status' => 'out_of_stock',
        ]);

        $this->get('/shop?q=HyperSound&category=audio&min_price=2000&max_price=5000&rating=4&in_stock=1&sort=price_asc')
            ->assertOk()
            ->assertSee('HyperSound ANC Headset')
            ->assertDontSee('Cotton Polo Tee');

        $this->getJson('/search/autocomplete?q=Hyper')
            ->assertOk()
            ->assertJsonFragment(['name' => 'HyperSound ANC Headset']);
    }
}
