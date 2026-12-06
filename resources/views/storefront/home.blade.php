@extends('layouts.storefront')

@section('title', 'SHOPNOVA — Everything You Love, All in One Place.')

@section('content')
{{-- 8. Hero Slider --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <div class="nova-hero-swiper swiper w-full rounded-3xl overflow-hidden shadow-lg">
        <div class="swiper-wrapper">
            @forelse($heroBanners as $banner)
                <div class="swiper-slide relative min-h-[360px] sm:min-h-[430px] flex items-center overflow-hidden" style="background-color: {{ $banner->bg_color ?? '#202334' }};">
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#202334]/90 via-[#202334]/65 to-[#202334]/20"></div>
                    <div class="relative z-10 max-w-xl p-8 sm:p-14 text-white">
                        @if($banner->badge)
                            <span class="inline-block px-3 py-1 rounded-full bg-[#FFBF47] text-[#202334] text-xs font-extrabold tracking-wider mb-4">
                                {{ $banner->badge }}
                            </span>
                        @endif
                        <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight mb-3">{{ $banner->title }}</h1>
                        @if($banner->subtitle)
                            <p class="text-sm sm:text-lg text-slate-200 mb-6">{{ $banner->subtitle }}</p>
                        @endif
                        @if($banner->button_text)
                            <a href="{{ $banner->button_url ?? route('shop') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#6C4CF1] px-6 py-3 text-sm font-bold text-white hover:bg-[#5938df] shadow-md transition">
                                <span>{{ $banner->button_text }}</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="swiper-slide bg-[#202334] text-white p-14 rounded-3xl">
                    <h1 class="text-4xl font-extrabold mb-3">Welcome to SHOPNOVA</h1>
                    <p class="text-slate-300 mb-6">Everything You Love, All in One Place.</p>
                    <a href="{{ route('shop') }}" class="nova-btn-primary">Shop Now</a>
                </div>
            @endforelse
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev !text-white"></div>
        <div class="swiper-button-next !text-white"></div>
    </div>
</section>

{{-- Value Highlights Strip --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="nova-card p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#6C4CF1]/10 text-[#6C4CF1] flex items-center justify-center shrink-0">
                <i data-lucide="truck" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="font-bold text-sm">Free Delivery</p>
                <p class="text-xs text-slate-500">On orders ₹999+</p>
            </div>
        </div>
        <div class="nova-card p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#27C99A]/15 text-[#148765] flex items-center justify-center shrink-0">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="font-bold text-sm">Razorpay Secured</p>
                <p class="text-xs text-slate-500">UPI, Cards & NetBanking</p>
            </div>
        </div>
        <div class="nova-card p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#FFBF47]/20 text-[#9c6900] flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="font-bold text-sm">Cash on Delivery</p>
                <p class="text-xs text-slate-500">Pay at your doorstep</p>
            </div>
        </div>
        <div class="nova-card p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#FF6B6B]/15 text-[#d13b3b] flex items-center justify-center shrink-0">
                <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="font-bold text-sm">7-Day Returns</p>
                <p class="text-xs text-slate-500">Hassle-free refunds</p>
            </div>
        </div>
    </div>
</section>

{{-- 9. Shop by Category --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#6C4CF1]">Curated Departments</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Shop by Category</h2>
        </div>
        <a href="{{ route('categories.index') }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">View All →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($shopCategories as $cat)
            <a href="{{ route('category.show', $cat->slug) }}" class="nova-card p-4 text-center group hover:-translate-y-1 hover:border-[#6C4CF1]">
                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" loading="lazy" class="w-full h-28 object-cover rounded-xl mb-3 bg-[#F5F6FA]">
                <h3 class="font-bold text-sm text-[#202334] group-hover:text-[#6C4CF1] transition">{{ $cat->name }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">Explore picks</p>
            </a>
        @endforeach
    </div>
</section>

{{-- 10. Trending Products --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#FF6B6B]">Popular Right Now</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Trending Products</h2>
        </div>
        <a href="{{ route('shop', ['sort' => 'popular']) }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">Explore All →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($trendingProducts as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

{{-- 11 & 12. Today's Deals + Flash Sale Countdown --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="rounded-3xl bg-[#202334] p-6 sm:p-10 text-white">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#FF6B6B] text-white text-xs font-extrabold tracking-wider mb-2">FLASH SALE</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold">Today's Unbeatable Deals</h2>
                <p class="text-sm text-slate-300 mt-1">Limited-quantity price drops ending soon.</p>
            </div>
            <div
                x-data="{
                    end: new Date('{{ \Carbon\Carbon::parse($flashDealEndsAt)->toIso8601String() }}').getTime(),
                    d: '00', h: '00', m: '00', s: '00',
                    tick() {
                        const diff = Math.max(0, this.end - Date.now());
                        this.d = String(Math.floor(diff / 86400000)).padStart(2, '0');
                        this.h = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                        this.m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                        this.s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                    }
                }"
                x-init="tick(); setInterval(() => tick(), 1000)"
                class="flex items-center gap-2.5"
            >
                <div class="px-3.5 py-2 rounded-xl bg-white/10 text-center min-w-14">
                    <span x-text="d" class="text-xl font-black text-[#FFBF47] block leading-none"></span>
                    <span class="text-[10px] uppercase text-slate-300">Days</span>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-white/10 text-center min-w-14">
                    <span x-text="h" class="text-xl font-black text-[#FFBF47] block leading-none"></span>
                    <span class="text-[10px] uppercase text-slate-300">Hrs</span>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-white/10 text-center min-w-14">
                    <span x-text="m" class="text-xl font-black text-[#FFBF47] block leading-none"></span>
                    <span class="text-[10px] uppercase text-slate-300">Min</span>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-white/10 text-center min-w-14">
                    <span x-text="s" class="text-xl font-black text-[#27C99A] block leading-none"></span>
                    <span class="text-[10px] uppercase text-slate-300">Sec</span>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-[#202334]">
            @foreach($dealProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

{{-- 13. Featured Products --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#6C4CF1]">Editor's Choice</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Featured Products</h2>
        </div>
        <a href="{{ route('shop') }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">Shop All →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($featuredProducts as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

{{-- 17. Promotional Banner --}}
@if($promoBanner)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="rounded-3xl overflow-hidden relative min-h-[240px] flex items-center p-8 sm:p-12 text-white shadow-md" style="background-color: {{ $promoBanner->bg_color ?? '#6C4CF1' }};">
        <img src="{{ $promoBanner->image_url }}" alt="{{ $promoBanner->title }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-[#202334]/90 via-[#6C4CF1]/75 to-[#6C4CF1]/35"></div>
        <div class="relative z-10 max-w-xl">
            @if($promoBanner->badge)
                <span class="inline-block px-3 py-1 rounded-full bg-[#FFBF47] text-[#202334] text-xs font-extrabold mb-3">{{ $promoBanner->badge }}</span>
            @endif
            <h2 class="text-2xl sm:text-4xl font-extrabold mb-2">{{ $promoBanner->title }}</h2>
            <p class="text-sm sm:text-base text-white/90 mb-5">{{ $promoBanner->subtitle }}</p>
            <a href="{{ $promoBanner->button_url ?? route('shop') }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-[#202334] px-5 py-2.5 text-sm font-bold hover:bg-[#FFBF47] transition">
                {{ $promoBanner->button_text ?? 'Shop Offer' }}
            </a>
        </div>
    </div>
</section>
@endif

{{-- 14 & 15. Best Sellers & New Arrivals --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#27C99A]">Customer Favorites</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Best Sellers</h2>
        </div>
        <a href="{{ route('best-sellers') }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">See All →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($bestSellers as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#6C4CF1]">Fresh Drops</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">New Arrivals</h2>
        </div>
        <a href="{{ route('new-arrivals') }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">See All →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($newArrivals as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

{{-- 16. Brand Showcase --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <h2 class="text-xl sm:text-2xl font-extrabold text-[#202334] mb-5">Official Brands on SHOPNOVA</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
        @foreach($brands as $brand)
            <a href="{{ route('brand.show', $brand->slug) }}" class="nova-card p-3 flex flex-col items-center justify-center gap-2 hover:border-[#6C4CF1] hover:-translate-y-0.5 overflow-hidden">
                <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#F5F6FA] shrink-0">
                    <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" loading="lazy" class="w-full h-full object-cover">
                </div>
                <span class="text-xs font-bold text-[#202334] truncate w-full text-center">{{ $brand->name }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- 18. Recommended Products --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#FFBF47]">Picked For You</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Recommended Products</h2>
        </div>
        <a href="{{ route('shop') }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">Browse More →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($recommendedProducts as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

{{-- 19. Customer Reviews --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334] mb-6">Loved by Verified Shoppers</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($customerReviews->take(3) as $review)
            <div class="nova-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-[#FFBF47] mb-3">
                        @for($i = 0; $i < $review->rating; $i++)
                            <i data-lucide="star" class="w-4 h-4 fill-[#FFBF47]"></i>
                        @endfor
                    </div>
                    <h3 class="font-bold text-[#202334] mb-1">{{ $review->title ?? 'Verified Review' }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">"{{ $review->comment }}"</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-bold text-[#202334]">{{ $review->user?->name ?? 'SHOPNOVA Customer' }}</span>
                    @if($review->product)
                        <a href="{{ route('product.show', $review->product->slug) }}" class="text-[#6C4CF1] font-semibold truncate max-w-[160px]">{{ $review->product->name }}</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 20. Newsletter Subscription --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="rounded-3xl bg-white border border-slate-200 p-8 sm:p-12 flex flex-col lg:flex-row items-center justify-between gap-6 shadow-sm">
        <div class="max-w-xl">
            <span class="inline-block px-3 py-1 rounded-full bg-[#27C99A]/15 text-[#137b5b] text-xs font-extrabold mb-2">SHOPNOVA CLUB</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Unlock ₹500 Welcome Savings & Drop Alerts</h2>
            <p class="text-sm text-slate-500 mt-1">Get early access to flash deals, curated lookbooks, and exclusive coupon drops.</p>
        </div>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="email" name="email" required placeholder="Enter your email address" class="sm:w-72 rounded-xl bg-[#F5F6FA] border border-slate-200 px-4 py-3 text-sm focus:bg-white focus:border-[#6C4CF1] outline-none">
            <button type="submit" class="nova-btn-primary px-6 py-3">Subscribe</button>
        </form>
    </div>
</section>

{{-- 21. Instagram-style Gallery --}}
@if($instagramBanners->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14" data-aos="fade-up">
    <div class="flex items-center justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#6C4CF1]">@SHOPNOVA.IN</span>
            <h2 class="text-2xl font-extrabold text-[#202334]">Styled by Our Community</h2>
        </div>
        <a href="{{ route('shop') }}" class="text-sm font-bold text-[#6C4CF1] hover:underline">Shop the Looks →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($instagramBanners as $ig)
            <a href="{{ $ig->button_url ?? route('shop') }}" class="group relative aspect-square rounded-2xl overflow-hidden bg-white shadow-sm">
                <img src="{{ $ig->image_url }}" alt="{{ $ig->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#202334]/80 to-transparent p-3 text-white opacity-0 group-hover:opacity-100 transition">
                    <p class="text-xs font-bold">{{ $ig->title }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
