<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(3, true));
        $regular = fake()->numberBetween(499, 9999);

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'sku' => 'SN-'.strtoupper(Str::random(8)),
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(2, true),
            'regular_price' => $regular,
            'sale_price' => (int) round($regular * 0.85),
            'cost_price' => (int) round($regular * 0.55),
            'stock_quantity' => 25,
            'low_stock_threshold' => 5,
            'stock_status' => 'in_stock',
            'status' => 'active',
            'is_featured' => true,
            'rating_avg' => 4.5,
            'rating_count' => 10,
        ];
    }
}
