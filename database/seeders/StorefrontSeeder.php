<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StorefrontSeeder extends Seeder
{
    public function run(): void
    {
        $heroBanners = [
            [
                'title' => 'Next-Gen Tech & Everyday Style',
                'subtitle' => 'Save up to 40% on NovaTech Electronics & SoundWave Audio',
                'badge' => 'FLASH SEASON SALE',
                'button_text' => 'Shop Deals Now',
                'button_url' => '/deals',
                'bg_color' => '#202334',
                'image' => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=1200&q=80',
                'location' => 'hero',
            ],
            [
                'title' => 'Fresh Wardrobe Drops',
                'subtitle' => 'Breathable linens, tailored silhouettes & bold seasonal colors',
                'badge' => 'NEW ARRIVALS',
                'button_text' => 'Explore Fashion',
                'button_url' => '/category/fashion',
                'bg_color' => '#2C225A',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=80',
                'location' => 'hero',
            ],
            [
                'title' => 'Upgrade Your Smart Home',
                'subtitle' => 'Modern kitchen appliances & Nordic decor built for Indian homes',
                'badge' => 'HOME & KITCHEN',
                'button_text' => 'Shop Home',
                'button_url' => '/category/home-kitchen',
                'bg_color' => '#14362E',
                'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
                'location' => 'hero',
            ],
        ];

        foreach ($heroBanners as $idx => $b) {
            Banner::updateOrCreate(
                ['title' => $b['title'], 'location' => 'hero'],
                [
                    'subtitle' => $b['subtitle'],
                    'badge' => $b['badge'],
                    'button_text' => $b['button_text'],
                    'button_url' => $b['button_url'],
                    'image' => $b['image'],
                    'bg_color' => $b['bg_color'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        Banner::updateOrCreate(
            ['title' => 'Use Code NOVA10 for Extra 10% Off', 'location' => 'promo'],
            [
                'subtitle' => 'Valid on orders above ₹1,499 — instant checkout discount',
                'badge' => 'LIMITED OFFER',
                'button_text' => 'Claim Offer',
                'button_url' => '/shop',
                'image' => 'https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?auto=format&fit=crop&w=1200&q=80',
                'bg_color' => '#6C4CF1',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        foreach ([
            ['Style Inspo #01', 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=80'],
            ['Workspace Setup', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80'],
            ['Morning Rituals', 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80'],
            ['Weekend Fit', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80'],
            ['Audio Studio', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80'],
            ['Home Glow', 'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=800&q=80'],
        ] as $idx => [$igTitle, $igImg]) {
            Banner::updateOrCreate(
                ['title' => $igTitle, 'location' => 'instagram'],
                [
                    'subtitle' => 'Shop the look featured by our community',
                    'button_url' => '/shop',
                    'image' => $igImg,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        Coupon::updateOrCreate(['code' => 'NOVA10'], [
            'name' => 'Flat 10% Off',
            'description' => '10% off on orders above ₹1,499 (max ₹1,000)',
            'type' => 'percentage',
            'value' => 10.00,
            'min_cart_value' => 1499.00,
            'max_discount' => 1000.00,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(6),
            'usage_limit' => 500,
            'per_customer_limit' => 3,
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'WELCOME500'], [
            'name' => 'Welcome ₹500 Off',
            'description' => 'Flat ₹500 off on orders above ₹3,999',
            'type' => 'fixed',
            'value' => 500.00,
            'min_cart_value' => 3999.00,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(6),
            'usage_limit' => 1000,
            'per_customer_limit' => 1,
            'is_active' => true,
        ]);

        ShippingMethod::updateOrCreate(['code' => 'standard'], [
            'name' => 'Standard Pan-India Delivery',
            'description' => 'Free above ₹999 • Reliable tracked courier in 3–5 business days',
            'rate' => 79.00,
            'free_shipping_threshold' => 999.00,
            'estimated_min_days' => 3,
            'estimated_max_days' => 5,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ShippingMethod::updateOrCreate(['code' => 'express'], [
            'name' => 'Express Priority Air',
            'description' => 'Guaranteed 1–2 business days across major Indian metros',
            'rate' => 199.00,
            'free_shipping_threshold' => 4999.00,
            'estimated_min_days' => 1,
            'estimated_max_days' => 2,
            'serviceable_pin_prefixes' => ['11', '40', '56', '60', '50', '70', '41'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $pages = [
            'about' => ['About SHOPNOVA', '<p>SHOPNOVA is India’s curated multi-category storefront bringing together authentic electronics, contemporary fashion, smart home essentials, beauty, fitness, and family favorites under one joyful roof.</p><p>Founded in Bengaluru, we pair transparent GST-compliant pricing with fast nationwide fulfillment, Razorpay UPI/card security, and trusted Cash on Delivery.</p>'],
            'privacy-policy' => ['Privacy Policy', '<p>We respect your privacy. Personal information collected during account registration, checkout, and support requests is encrypted and used solely to fulfill orders and enhance your SHOPNOVA experience.</p>'],
            'terms' => ['Terms & Conditions', '<p>By placing an order on SHOPNOVA, you agree to provide accurate delivery details. All prices are displayed in INR (₹) and include applicable invoice tax details.</p>'],
            'shipping-policy' => ['Shipping Policy', '<p>Orders placed before 2:00 PM IST are dispatched the same business day. Standard shipping is free on orders of ₹999 and above. Express Air delivery is available for serviceable metro PIN codes.</p>'],
            'return-policy' => ['Return & Refund Policy', '<p>Delivered items in original condition with tags/packaging may be returned within 7 days of delivery. Refunds for prepaid Razorpay orders are credited back to the original payment method within 5–7 business days.</p>'],
            'cancellation-policy' => ['Cancellation Policy', '<p>Orders can be cancelled directly from your Customer Dashboard while in Pending, Confirmed, or Processing status before shipment dispatch.</p>'],
        ];

        foreach ($pages as $slug => [$title, $content]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'content' => $content,
                'is_active' => true,
                'seo_title' => "{$title} | SHOPNOVA",
                'seo_description' => "{$title} for SHOPNOVA customers.",
            ]);
        }

        $faqs = [
            ['Orders & Shipping', 'How long does delivery take?', 'Standard delivery takes 3–5 business days pan-India. Metro express delivery arrives in 1–2 business days.'],
            ['Orders & Shipping', 'Do you offer free shipping?', 'Yes! Orders of ₹999 or above qualify automatically for free Standard Delivery.'],
            ['Payments', 'What payment methods does SHOPNOVA accept?', 'We support Razorpay (UPI, Credit/Debit Cards, NetBanking, Wallets) and Cash on Delivery (COD) on eligible orders up to ₹25,000.'],
            ['Returns & Refunds', 'How do I request a return or refund?', 'Go to My Account → Orders, select your delivered order, and submit a Return Request. Our team processes approvals within 24 hours.'],
        ];
        foreach ($faqs as $idx => [$cat, $q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['category' => $cat, 'answer' => $a, 'sort_order' => $idx + 1, 'is_active' => true]);
        }

        $blogCat1 = BlogCategory::updateOrCreate(['slug' => 'tech-guides'], ['name' => 'Tech Guides', 'is_active' => true]);
        $blogCat2 = BlogCategory::updateOrCreate(['slug' => 'style-living'], ['name' => 'Style & Living', 'is_active' => true]);
        $admin = User::where('is_admin', true)->first();

        $blogs = [
            ['How to Pick the Best ANC Headphones in 2026', $blogCat1->id, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=80', 'From multi-point Bluetooth to battery longevity, here is everything you should check before upgrading your daily audio gear.'],
            ['5 Smart Kitchen Upgrades That Save 30 Minutes Daily', $blogCat2->id, 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1000&q=80', 'Discover how modern digital air fryers and compact espresso stations streamline weekday cooking without crowding your countertop.'],
            ['Building a Breathable All-Season Capsule Wardrobe', $blogCat2->id, 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80', 'Learn how to mix tailored linen shirts, classic chinos, and versatile layers for Indian weather year-round.'],
        ];
        foreach ($blogs as $idx => [$title, $catId, $imgUrl, $excerpt]) {
            $slug = Str::slug($title);
            Blog::updateOrCreate(['slug' => $slug], [
                'blog_category_id' => $catId,
                'author_id' => $admin?->id,
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => "<p>{$excerpt}</p><p>At SHOPNOVA, our merchandising specialists test every flagship release for real-world Indian conditions—power efficiency, comfort, after-sales warranty, and honest price-to-performance ratio.</p><p>Explore our curated catalog to compare specifications, verified customer reviews, and seasonal flash deals.</p>",
                'featured_image' => $imgUrl,
                'status' => 'published',
                'published_at' => now()->subDays(5 - $idx),
                'seo_title' => "{$title} | SHOPNOVA Journal",
                'seo_description' => $excerpt,
            ]);
        }

        $defaultSettings = [
            ['general', 'site_name', 'SHOPNOVA', 'text'],
            ['general', 'site_tagline', 'Everything You Love, All in One Place.', 'text'],
            ['general', 'announcement_text', 'Free Pan-India Shipping above ₹999 • Use code NOVA10 for 10% OFF!', 'text'],
            ['general', 'support_email', 'support@shopnova.in', 'text'],
            ['general', 'support_phone', '+91 80 4567 8900', 'text'],
            ['payment', 'cod_enabled', '1', 'boolean'],
            ['payment', 'cod_fee', '49', 'integer'],
            ['payment', 'cod_max_order', '25000', 'integer'],
            ['payment', 'razorpay_enabled', '1', 'boolean'],
            ['shipping', 'free_shipping_threshold', '999', 'integer'],
            ['tax', 'prices_include_tax', '0', 'boolean'],
            ['seo', 'meta_title', 'SHOPNOVA — Everything You Love, All in One Place', 'text'],
            ['seo', 'meta_description', 'Shop electronics, fashion, home & kitchen, beauty, sports & toys on SHOPNOVA with Razorpay & Cash on Delivery.', 'text'],
        ];
        foreach ($defaultSettings as [$grp, $key, $val, $type]) {
            Setting::updateOrCreate(['key' => $key], ['group' => $grp, 'value' => $val, 'type' => $type]);
        }

        NewsletterSubscriber::updateOrCreate(['email' => 'vip@shopnova.in'], ['name' => 'VIP Shopper', 'status' => 'subscribed', 'subscribed_at' => now()]);
    }
}
