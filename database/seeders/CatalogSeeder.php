<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $gst5 = TaxRate::updateOrCreate(['code' => 'GST5'], ['name' => 'GST 5%', 'rate' => 5.00, 'cgst_rate' => 2.50, 'sgst_rate' => 2.50, 'igst_rate' => 5.00, 'is_default' => false, 'is_active' => true]);
        $gst12 = TaxRate::updateOrCreate(['code' => 'GST12'], ['name' => 'GST 12%', 'rate' => 12.00, 'cgst_rate' => 6.00, 'sgst_rate' => 6.00, 'igst_rate' => 12.00, 'is_default' => false, 'is_active' => true]);
        $gst18 = TaxRate::updateOrCreate(['code' => 'GST18'], ['name' => 'GST 18%', 'rate' => 18.00, 'cgst_rate' => 9.00, 'sgst_rate' => 9.00, 'igst_rate' => 18.00, 'is_default' => true, 'is_active' => true]);

        $categoryTree = [
            'Fashion' => [
                'img' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80',
                'banner' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=80',
                'sub' => [
                    "Men's Fashion" => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80',
                    "Women's Fashion" => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                    'Kids Fashion' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'Electronics' => [
                'img' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                'banner' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=1200&q=80',
                'sub' => [
                    'Mobiles' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80',
                    'Laptops' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
                    'Headphones' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'Home & Kitchen' => [
                'img' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=800&q=80',
                'banner' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
                'sub' => [
                    'Furniture' => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=800&q=80',
                    'Kitchen Appliances' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=800&q=80',
                    'Home Decor' => 'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'Beauty' => [
                'img' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=80',
                'banner' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1200&q=80',
                'sub' => [
                    'Skincare' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=800&q=80',
                    'Makeup' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'Sports' => [
                'img' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80',
                'banner' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'sub' => [
                    'Fitness' => 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?auto=format&fit=crop&w=800&q=80',
                    'Outdoor' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'Toys & Baby' => [
                'img' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=800&q=80',
                'banner' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1200&q=80',
                'sub' => [
                    'Toys' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=800&q=80',
                    'Baby Products' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=800&q=80',
                ],
            ],
        ];

        $categoriesMap = [];
        $sort = 1;
        foreach ($categoryTree as $parentName => $meta) {
            $slug = Str::slug($parentName);
            $parent = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $parentName,
                    'description' => "Discover top-rated {$parentName} essentials curated for quality and everyday style.",
                    'image' => $meta['img'],
                    'banner' => $meta['banner'],
                    'status' => true,
                    'is_featured' => true,
                    'sort_order' => $sort++,
                    'seo_title' => "{$parentName} | SHOPNOVA",
                    'seo_description' => "Shop {$parentName} online at SHOPNOVA with fast shipping across India.",
                ]
            );
            $categoriesMap[$parentName] = $parent;

            $subSort = 1;
            foreach ($meta['sub'] as $subName => $subImgUrl) {
                $subSlug = Str::slug($subName);
                $sub = Category::updateOrCreate(
                    ['slug' => $subSlug],
                    [
                        'parent_id' => $parent->id,
                        'name' => $subName,
                        'description' => "Shop authentic {$subName} collections at unbeatable SHOPNOVA value.",
                        'image' => $subImgUrl,
                        'status' => true,
                        'is_featured' => true,
                        'sort_order' => $subSort++,
                        'seo_title' => "{$subName} | {$parentName} | SHOPNOVA",
                        'seo_description' => "Explore {$subName} at SHOPNOVA.",
                    ]
                );
                $categoriesMap[$subName] = $sub;
            }
        }

        $brandDefs = [
            ['name' => 'NovaTech', 'logo' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=400&q=80', 'desc' => 'Precision consumer electronics & smart audio.'],
            ['name' => 'UrbanLoom', 'logo' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=400&q=80', 'desc' => 'Contemporary Indian & global casual apparel.'],
            ['name' => 'AuraHome', 'logo' => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=400&q=80', 'desc' => 'Thoughtfully designed home & kitchen appliances.'],
            ['name' => 'GlowCraft', 'logo' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=400&q=80', 'desc' => 'Dermatologist-tested botanical skincare & beauty.'],
            ['name' => 'PulseFit', 'logo' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=400&q=80', 'desc' => 'Performance activewear and home fitness gear.'],
            ['name' => 'KiddoJoy', 'logo' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=400&q=80', 'desc' => 'Safe, imaginative toys & baby essentials.'],
            ['name' => 'SoundWave', 'logo' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=400&q=80', 'desc' => 'Studio-grade wireless headphones and speakers.'],
            ['name' => 'VerveStyle', 'logo' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80', 'desc' => 'Tailored everyday fashion for work & weekend.'],
        ];

        $brandsMap = [];
        foreach ($brandDefs as $b) {
            $slug = Str::slug($b['name']);
            $brandsMap[$b['name']] = Brand::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $b['name'],
                    'logo' => $b['logo'],
                    'description' => $b['desc'],
                    'website' => "https://{$slug}.example.com",
                    'status' => true,
                    'is_featured' => true,
                    'seo_title' => "{$b['name']} Official Store | SHOPNOVA",
                ]
            );
        }

        $sizeAttr = ProductAttribute::updateOrCreate(['slug' => 'size'], ['name' => 'Size', 'type' => 'select']);
        $colorAttr = ProductAttribute::updateOrCreate(['slug' => 'color'], ['name' => 'Color', 'type' => 'color']);

        foreach (['S', 'M', 'L', 'XL', 'Standard', '128GB', '256GB'] as $sizeVal) {
            ProductAttributeValue::firstOrCreate(['product_attribute_id' => $sizeAttr->id, 'value' => $sizeVal]);
        }
        foreach ([
            ['Midnight Dark', '#202334'],
            ['Nova Purple', '#6C4CF1'],
            ['Coral Pop', '#FF6B6B'],
            ['Mint Fresh', '#27C99A'],
            ['Solar Yellow', '#FFBF47'],
        ] as [$cName, $cHex]) {
            ProductAttributeValue::firstOrCreate(['product_attribute_id' => $colorAttr->id, 'value' => $cName], ['color_hex' => $cHex]);
        }

        $imgHeadphones = [
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
        ];
        $imgPhone = [
            'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=800&q=80',
        ];
        $imgLaptop = [
            'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=800&q=80',
        ];
        $imgEarbuds = [
            'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
        ];

        $productsData = [
            ['name' => 'NovaPulse ANC Wireless Headphones', 'cat' => 'Headphones', 'brand' => 'SoundWave', 'reg' => 7999, 'sale' => 5499, 'cost' => 3100, 'stock' => 45, 'tax' => $gst18, 'flags' => ['featured', 'trending', 'deal', 'best_seller'], 'imgs' => $imgHeadphones, 'variants' => [['Midnight Dark', '#202334', 'Standard', 5499, 25], ['Nova Purple', '#6C4CF1', 'Standard', 5699, 20]]],
            ['name' => 'Apex Pro 5G Smartphone 256GB', 'cat' => 'Mobiles', 'brand' => 'NovaTech', 'reg' => 42999, 'sale' => 36999, 'cost' => 29000, 'stock' => 28, 'tax' => $gst18, 'flags' => ['featured', 'trending', 'best_seller'], 'imgs' => $imgPhone, 'variants' => [['Midnight Dark', '#202334', '128GB', 32999, 14], ['Nova Purple', '#6C4CF1', '256GB', 36999, 14]]],
            ['name' => 'AeroBook Slim 14 Ultra Laptop', 'cat' => 'Laptops', 'brand' => 'NovaTech', 'reg' => 74999, 'sale' => 64999, 'cost' => 52000, 'stock' => 14, 'tax' => $gst18, 'flags' => ['featured', 'recommended'], 'imgs' => $imgLaptop, 'variants' => []],
            ['name' => 'StudioBuds True Wireless Earphones', 'cat' => 'Headphones', 'brand' => 'SoundWave', 'reg' => 3999, 'sale' => 2499, 'cost' => 1250, 'stock' => 80, 'tax' => $gst18, 'flags' => ['deal', 'new_arrival', 'best_seller'], 'imgs' => $imgEarbuds, 'variants' => [['Mint Fresh', '#27C99A', 'Standard', 2499, 40], ['Coral Pop', '#FF6B6B', 'Standard', 2499, 40]]],
            ['name' => 'UrbanLoom Essential Linen Shirt', 'cat' => "Men's Fashion", 'brand' => 'UrbanLoom', 'reg' => 2499, 'sale' => 1699, 'cost' => 750, 'stock' => 60, 'tax' => $gst12, 'flags' => ['featured', 'trending', 'new_arrival'], 'imgs' => ['https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80'], 'variants' => [['Mint Fresh', '#27C99A', 'M', 1699, 20], ['Midnight Dark', '#202334', 'L', 1699, 20], ['Nova Purple', '#6C4CF1', 'XL', 1699, 20]]],
            ['name' => 'VerveStyle Tailored Blazer', 'cat' => "Men's Fashion", 'brand' => 'VerveStyle', 'reg' => 5999, 'sale' => 4299, 'cost' => 2100, 'stock' => 24, 'tax' => $gst12, 'flags' => ['recommended'], 'imgs' => ['https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80'], 'variants' => [['Midnight Dark', '#202334', 'M', 4299, 12], ['Midnight Dark', '#202334', 'L', 4299, 12]]],
            ['name' => 'VerveStyle Pleated Midi Dress', 'cat' => "Women's Fashion", 'brand' => 'VerveStyle', 'reg' => 3499, 'sale' => 2599, 'cost' => 1200, 'stock' => 36, 'tax' => $gst12, 'flags' => ['featured', 'trending', 'best_seller'], 'imgs' => ['https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=80'], 'variants' => [['Coral Pop', '#FF6B6B', 'S', 2599, 12], ['Nova Purple', '#6C4CF1', 'M', 2599, 12], ['Mint Fresh', '#27C99A', 'L', 2599, 12]]],
            ['name' => 'UrbanLoom Cozy Oversized Hoodie', 'cat' => "Women's Fashion", 'brand' => 'UrbanLoom', 'reg' => 2299, 'sale' => 1599, 'cost' => 700, 'stock' => 50, 'tax' => $gst12, 'flags' => ['new_arrival', 'deal'], 'imgs' => ['https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80'], 'variants' => [['Solar Yellow', '#FFBF47', 'S', 1599, 25], ['Nova Purple', '#6C4CF1', 'M', 1599, 25]]],
            ['name' => 'KiddoJoy Organic Cotton Co-ord Set', 'cat' => 'Kids Fashion', 'brand' => 'KiddoJoy', 'reg' => 1499, 'sale' => 999, 'cost' => 420, 'stock' => 40, 'tax' => $gst5, 'flags' => ['new_arrival', 'recommended'], 'imgs' => ['https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'AuraHome Nordic Accent Lounge Chair', 'cat' => 'Furniture', 'brand' => 'AuraHome', 'reg' => 14999, 'sale' => 11999, 'cost' => 7200, 'stock' => 10, 'tax' => $gst18, 'flags' => ['featured', 'recommended'], 'imgs' => ['https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'AuraHome Digital Air Fryer 5.5L', 'cat' => 'Kitchen Appliances', 'brand' => 'AuraHome', 'reg' => 6999, 'sale' => 4899, 'cost' => 2800, 'stock' => 32, 'tax' => $gst18, 'flags' => ['deal', 'best_seller', 'trending'], 'imgs' => ['https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'AuraHome Espresso Barista Machine', 'cat' => 'Kitchen Appliances', 'brand' => 'AuraHome', 'reg' => 18999, 'sale' => 14999, 'cost' => 9400, 'stock' => 12, 'tax' => $gst18, 'flags' => ['featured'], 'imgs' => ['https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'AuraHome Ceramic Vase Trio Set', 'cat' => 'Home Decor', 'brand' => 'AuraHome', 'reg' => 1999, 'sale' => 1399, 'cost' => 600, 'stock' => 42, 'tax' => $gst12, 'flags' => ['new_arrival', 'recommended'], 'imgs' => ['https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'GlowCraft Vitamin C Radiance Serum', 'cat' => 'Skincare', 'brand' => 'GlowCraft', 'reg' => 1299, 'sale' => 899, 'cost' => 320, 'stock' => 95, 'tax' => $gst18, 'flags' => ['best_seller', 'trending', 'recommended'], 'imgs' => ['https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'GlowCraft Hydra-Barrier Night Cream', 'cat' => 'Skincare', 'brand' => 'GlowCraft', 'reg' => 1499, 'sale' => 1099, 'cost' => 410, 'stock' => 65, 'tax' => $gst18, 'flags' => ['new_arrival'], 'imgs' => ['https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'GlowCraft Velvet Matte Lip Kit', 'cat' => 'Makeup', 'brand' => 'GlowCraft', 'reg' => 1799, 'sale' => 1299, 'cost' => 480, 'stock' => 54, 'tax' => $gst18, 'flags' => ['deal', 'featured'], 'imgs' => ['https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'PulseFit Adjustable Dumbbell Set 20kg', 'cat' => 'Fitness', 'brand' => 'PulseFit', 'reg' => 5499, 'sale' => 3999, 'cost' => 2200, 'stock' => 22, 'tax' => $gst18, 'flags' => ['best_seller', 'deal'], 'imgs' => ['https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'PulseFit TPE Alignment Yoga Mat', 'cat' => 'Fitness', 'brand' => 'PulseFit', 'reg' => 1599, 'sale' => 1099, 'cost' => 450, 'stock' => 70, 'tax' => $gst12, 'flags' => ['trending', 'recommended'], 'imgs' => ['https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'PulseFit Trail Hydration Backpack', 'cat' => 'Outdoor', 'brand' => 'PulseFit', 'reg' => 2999, 'sale' => 2199, 'cost' => 1050, 'stock' => 18, 'tax' => $gst18, 'flags' => ['new_arrival'], 'imgs' => ['https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'KiddoJoy Magnetic STEM Building Tiles', 'cat' => 'Toys', 'brand' => 'KiddoJoy', 'reg' => 2799, 'sale' => 1999, 'cost' => 920, 'stock' => 44, 'tax' => $gst12, 'flags' => ['featured', 'best_seller'], 'imgs' => ['https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'KiddoJoy Smart Baby Monitor HD', 'cat' => 'Baby Products', 'brand' => 'KiddoJoy', 'reg' => 6499, 'sale' => 4999, 'cost' => 2700, 'stock' => 4, 'tax' => $gst18, 'flags' => ['recommended'], 'imgs' => ['https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'NovaTech UltraWatch AMOLED Smartwatch', 'cat' => 'Mobiles', 'brand' => 'NovaTech', 'reg' => 6999, 'sale' => 4499, 'cost' => 2300, 'stock' => 38, 'tax' => $gst18, 'flags' => ['deal', 'trending', 'featured'], 'imgs' => ['https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'SoundWave BoomMini Portable Speaker', 'cat' => 'Headphones', 'brand' => 'SoundWave', 'reg' => 3499, 'sale' => 2399, 'cost' => 1150, 'stock' => 3, 'tax' => $gst18, 'flags' => ['new_arrival'], 'imgs' => ['https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
            ['name' => 'UrbanLoom Classic Chino Trousers', 'cat' => "Men's Fashion", 'brand' => 'UrbanLoom', 'reg' => 2199, 'sale' => 1499, 'cost' => 680, 'stock' => 48, 'tax' => $gst12, 'flags' => ['best_seller'], 'imgs' => ['https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=800&q=80'], 'variants' => []],
        ];

        $createdProducts = [];

        foreach ($productsData as $idx => $item) {
            $slug = Str::slug($item['name']);
            $sku = 'SN-'.str_pad((string) ($idx + 101), 4, '0', STR_PAD_LEFT);
            $category = $categoriesMap[$item['cat']] ?? $categoriesMap['Electronics'];
            $brand = $brandsMap[$item['brand']] ?? null;
            $flags = $item['flags'];

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'brand_id' => $brand?->id,
                    'tax_rate_id' => $item['tax']->id,
                    'name' => $item['name'],
                    'sku' => $sku,
                    'short_description' => "Crafted for daily reliability — {$item['name']} delivers premium quality, verified durability, and effortless style.",
                    'description' => "<p>Experience next-level everyday quality with the <strong>{$item['name']}</strong> by {$item['brand']}. Engineered with thoughtful materials and backed by SHOPNOVA's quality assurance guarantee.</p><ul><li>100% genuine {$item['brand']} product with manufacturer warranty</li><li>Fast pan-India dispatch with real-time order tracking</li><li>Easy 7-day returns & GST-compliant tax invoice included</li></ul>",
                    'regular_price' => $item['reg'],
                    'sale_price' => $item['sale'],
                    'cost_price' => $item['cost'],
                    'stock_quantity' => $item['stock'],
                    'low_stock_threshold' => 5,
                    'stock_status' => $item['stock'] > 0 ? 'in_stock' : 'out_of_stock',
                    'weight' => 0.85,
                    'dimensions' => '24 x 16 x 8 cm',
                    'is_featured' => in_array('featured', $flags, true),
                    'is_trending' => in_array('trending', $flags, true),
                    'is_deal' => in_array('deal', $flags, true),
                    'deal_ends_at' => in_array('deal', $flags, true) ? now()->addDays(3) : null,
                    'is_new_arrival' => in_array('new_arrival', $flags, true),
                    'is_best_seller' => in_array('best_seller', $flags, true),
                    'is_recommended' => in_array('recommended', $flags, true),
                    'has_variants' => count($item['variants']) > 0,
                    'status' => 'active',
                    'sales_count' => ($idx + 1) * 7,
                    'seo_title' => "{$item['name']} | Buy Online at SHOPNOVA",
                    'seo_description' => "Buy {$item['name']} at ₹{$item['sale']} on SHOPNOVA. Fast shipping, Razorpay & Cash on Delivery available.",
                ]
            );

            $product->images()->delete();
            foreach ($item['imgs'] as $imgIdx => $liveUrl) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $liveUrl,
                    'alt_text' => "{$item['name']} view ".($imgIdx + 1),
                    'sort_order' => $imgIdx,
                    'is_primary' => $imgIdx === 0,
                ]);
            }

            if (!empty($item['variants'])) {
                $product->variants()->delete();
                foreach ($item['variants'] as $vIdx => [$color, $hex, $size, $vPrice, $vStock]) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => "{$color} / {$size}",
                        'sku' => "{$sku}-V".($vIdx + 1),
                        'size' => $size,
                        'color' => $color,
                        'color_hex' => $hex,
                        'regular_price' => $item['reg'],
                        'sale_price' => $vPrice,
                        'cost_price' => $item['cost'],
                        'stock_quantity' => $vStock,
                        'image' => $item['imgs'][0] ?? null,
                        'is_active' => true,
                    ]);
                }
                $product->syncStockStatus();
            }

            $createdProducts[] = $product;
        }

        foreach ($createdProducts as $i => $product) {
            $next1 = $createdProducts[($i + 1) % count($createdProducts)];
            $next2 = $createdProducts[($i + 2) % count($createdProducts)];
            $product->relatedProducts()->syncWithoutDetaching([
                $next1->id => ['relation_type' => 'related'],
                $next2->id => ['relation_type' => 'related'],
            ]);
        }

        $customers = User::where('is_admin', false)->get();
        if ($customers->isNotEmpty()) {
            $reviewSnippets = [
                [5, 'Exceeded my expectations!', 'Build quality and packaging were top-notch. Arrived in 2 days in Bengaluru.'],
                [5, 'Worth every rupee', 'Super responsive, looks premium in person, and the SHOPNOVA deal price made it unbeatable.'],
                [4, 'Great daily essential', 'Really solid performance and clean design. Would happily recommend to friends.'],
            ];
            foreach (array_slice($createdProducts, 0, 12) as $idx => $product) {
                $reviewer = $customers[$idx % $customers->count()];
                [$rating, $title, $comment] = $reviewSnippets[$idx % count($reviewSnippets)];
                Review::updateOrCreate(
                    ['product_id' => $product->id, 'user_id' => $reviewer->id],
                    [
                        'rating' => $rating,
                        'title' => $title,
                        'comment' => $comment,
                        'is_verified_purchase' => true,
                        'status' => 'approved',
                    ]
                );
                $product->recalculateRating();
            }
        }
    }
}
