<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SHOPNOVA — Everything You Love, All in One Place.')</title>
    <meta name="description" content="@yield('meta_description', 'Shop curated electronics, fashion, home & kitchen, beauty, sports & toys on SHOPNOVA with Razorpay & Cash on Delivery.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'SHOPNOVA — Everything You Love, All in One Place.')">
    <meta property="og:description" content="@yield('meta_description', 'Shop curated multi-category essentials on SHOPNOVA.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <script type="application/ld+json">
    {!! json_encode([
        chr(64).'context' => 'https://schema.org',
        chr(64).'type' => 'Organization',
        'name' => 'SHOPNOVA',
        'url' => url('/'),
        'description' => 'Everything You Love, All in One Place.',
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
</head>
<body class="min-h-screen flex flex-col bg-[#F5F6FA] text-[#202334] overflow-x-hidden" x-data="{ mobileNav: false }">

    {{-- 1. Announcement Bar --}}
    <div class="bg-[#202334] text-white text-xs sm:text-sm py-2 px-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <p class="truncate font-medium">
                <span class="inline-block w-2 h-2 rounded-full bg-[#27C99A] mr-2"></span>
                {{ $announcementText ?? 'Free Pan-India Shipping above ₹999 • Use code NOVA10 for 10% OFF!' }}
            </p>
            <div class="hidden md:flex items-center gap-4 text-xs text-slate-300 shrink-0">
                <a href="{{ route('deals') }}" class="hover:text-[#FFBF47] transition">Flash Deals</a>
                <a href="{{ route('faq') }}" class="hover:text-white transition">Help & FAQ</a>
                <a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a>
            </div>
        </div>
    </div>

    {{-- 2. Header & Mega Menu --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileNav = !mobileNav" class="lg:hidden p-2 rounded-xl hover:bg-slate-100" aria-label="Toggle Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-[#6C4CF1] flex items-center justify-center shadow-sm">
                        <span class="text-white font-black text-lg">S</span>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight text-[#202334] block leading-none">SHOP<span class="text-[#6C4CF1]">NOVA</span></span>
                        <span class="text-[10px] font-semibold tracking-wider text-slate-400 hidden sm:block">EVERYTHING YOU LOVE</span>
                    </div>
                </a>
            </div>

            {{-- 3. Search Bar with Autocomplete --}}
            <div
                class="hidden md:block flex-1 max-w-xl relative"
                x-data="{
                    q: '{{ request('q') }}',
                    results: [],
                    open: false,
                    async search() {
                        if (this.q.trim().length < 2) { this.results = []; this.open = false; return; }
                        const res = await fetch('/search/autocomplete?q=' + encodeURIComponent(this.q));
                        this.results = await res.json();
                        this.open = true;
                    }
                }"
                @click.away="open = false"
            >
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <input
                        type="text"
                        name="q"
                        x-model="q"
                        @input.debounce.250ms="search()"
                        @focus="if (results.length) open = true"
                        placeholder="Search mobiles, linen shirts, headphones, skincare..."
                        class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 pl-4 pr-12 py-2.5 text-sm focus:bg-white focus:border-[#6C4CF1] focus:ring-2 focus:ring-[#6C4CF1]/20 outline-none transition"
                    >
                    <button type="submit" aria-label="Search" class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-lg bg-[#6C4CF1] text-white hover:bg-[#5938df] transition">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>
                <div x-show="open && results.length" x-cloak class="absolute left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                    <template x-for="item in results" :key="item.id">
                        <a :href="item.url" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#F5F6FA] transition">
                            <img :src="item.image" :alt="item.name" class="w-10 h-10 rounded-lg object-cover bg-slate-100">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-[#202334] truncate" x-text="item.name"></p>
                                <p class="text-xs font-bold text-[#6C4CF1]" x-text="item.price"></p>
                            </div>
                        </a>
                    </template>
                </div>
            </div>

            {{-- 5, 6, 7. Account, Wishlist, Cart --}}
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ auth()->user()->isAdminPanelUser() ? route('admin.dashboard') : route('account.dashboard') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-sm font-semibold transition">
                        <i data-lucide="user" class="w-5 h-5 text-[#6C4CF1]"></i>
                        <span class="hidden sm:inline">{{ Str::words(auth()->user()->name, 1, '') }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-sm font-semibold transition">
                        <i data-lucide="user" class="w-5 h-5"></i>
                        <span class="hidden sm:inline">Sign In</span>
                    </a>
                @endauth

                <a href="{{ route('account.wishlist') }}" aria-label="Wishlist" class="relative p-2.5 rounded-xl hover:bg-slate-100 transition">
                    <i data-lucide="heart" class="w-5 h-5 text-[#202334]"></i>
                    <span data-wishlist-count class="absolute -top-0.5 -right-0.5 min-w-5 h-5 px-1 rounded-full bg-[#FF6B6B] text-white text-[11px] font-bold flex items-center justify-center">{{ $globalWishlistCount ?? 0 }}</span>
                </a>

                <a href="{{ route('cart.index') }}" aria-label="Shopping Cart" class="relative inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-[#202334] text-white hover:bg-[#6C4CF1] transition">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    <span class="text-sm font-semibold hidden sm:inline">Cart</span>
                    <span data-cart-count class="px-1.5 py-0.5 rounded-full bg-[#FFBF47] text-[#202334] text-xs font-extrabold">{{ $globalCartCount ?? 0 }}</span>
                </a>
            </div>
        </div>

        {{-- 4. Category Mega Menu Bar --}}
        <nav class="hidden lg:block border-t border-slate-100 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-12">
                <ul class="flex items-center gap-6 text-sm font-semibold">
                    <li><a href="{{ route('shop') }}" class="text-[#202334] hover:text-[#6C4CF1] transition">All Products</a></li>
                    @foreach(($navCategories ?? collect()) as $cat)
                        <li class="relative group py-3">
                            <a href="{{ route('category.show', $cat->slug) }}" class="inline-flex items-center gap-1 text-[#202334] hover:text-[#6C4CF1] transition">
                                <span>{{ $cat->name }}</span>
                                @if($cat->activeChildren->isNotEmpty())
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                                @endif
                            </a>
                            @if($cat->activeChildren->isNotEmpty())
                                <div class="hidden group-hover:block absolute left-0 top-full w-64 bg-white rounded-2xl shadow-xl border border-slate-100 p-4 z-50">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">{{ $cat->name }}</p>
                                    <div class="flex flex-col gap-1.5">
                                        @foreach($cat->activeChildren as $child)
                                            <a href="{{ route('category.show', $child->slug) }}" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-[#6C4CF1]/10 hover:text-[#6C4CF1] transition">
                                                {{ $child->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <div class="flex items-center gap-4 text-xs font-bold">
                    <a href="{{ route('deals') }}" class="px-3 py-1 rounded-full bg-[#FF6B6B]/10 text-[#FF6B6B] hover:bg-[#FF6B6B] hover:text-white transition">Today's Deals</a>
                    <a href="{{ route('new-arrivals') }}" class="text-[#27C99A] hover:underline">New Arrivals</a>
                    <a href="{{ route('best-sellers') }}" class="text-[#6C4CF1] hover:underline">Best Sellers</a>
                    <a href="{{ route('blog.index') }}" class="text-slate-600 hover:text-[#202334]">Journal</a>
                </div>
            </div>
        </nav>

        {{-- Mobile Drawer --}}
        <div x-show="mobileNav" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3">
            <form action="{{ route('search') }}" method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search SHOPNOVA..." class="flex-1 rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <button type="submit" class="nova-btn-primary px-4 py-2">Go</button>
            </form>
            <div class="grid grid-cols-2 gap-2 text-sm font-semibold">
                <a href="{{ route('shop') }}" class="p-2.5 rounded-xl bg-[#F5F6FA]">All Products</a>
                <a href="{{ route('deals') }}" class="p-2.5 rounded-xl bg-[#FF6B6B]/10 text-[#FF6B6B]">Flash Deals</a>
                <a href="{{ route('new-arrivals') }}" class="p-2.5 rounded-xl bg-[#27C99A]/10 text-[#202334]">New Arrivals</a>
                <a href="{{ route('categories.index') }}" class="p-2.5 rounded-xl bg-[#6C4CF1]/10 text-[#6C4CF1]">Categories</a>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mt-4 rounded-xl bg-[#27C99A]/15 border border-[#27C99A]/40 text-[#12664d] px-4 py-3 text-sm font-semibold flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mt-4 rounded-xl bg-[#FF6B6B]/15 border border-[#FF6B6B]/40 text-[#9c2424] px-4 py-3 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mt-4 rounded-xl bg-[#FF6B6B]/10 border border-[#FF6B6B]/30 text-[#9c2424] px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- 22. Footer --}}
    <footer class="bg-[#202334] text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-[#6C4CF1] flex items-center justify-center text-white font-black">S</div>
                    <span class="text-xl font-extrabold text-white">SHOP<span class="text-[#FFBF47]">NOVA</span></span>
                </a>
                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                    Everything You Love, All in One Place. Curated multi-category storefront with GST invoices, Razorpay UPI/cards & Cash on Delivery.
                </p>
                <p class="text-xs text-slate-400">Bengaluru, Karnataka • support@shopnova.in</p>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Shop</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('shop') }}" class="hover:text-white transition">All Products</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Browse Categories</a></li>
                    <li><a href="{{ route('deals') }}" class="hover:text-[#FFBF47] transition">Today's Deals</a></li>
                    <li><a href="{{ route('new-arrivals') }}" class="hover:text-white transition">New Arrivals</a></li>
                    <li><a href="{{ route('best-sellers') }}" class="hover:text-white transition">Best Sellers</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Company & Policies</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Journal & Guides</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white transition">Help & FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Support</a></li>
                    <li><a href="{{ route('shipping-policy') }}" class="hover:text-white transition">Shipping Policy</a></li>
                    <li><a href="{{ route('return-policy') }}" class="hover:text-white transition">Return Policy</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Legal & Insider Perks</h4>
                <ul class="space-y-2 text-sm mb-5">
                    <li><a href="{{ route('privacy-policy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white transition">Terms & Conditions</a></li>
                    <li><a href="{{ route('cancellation-policy') }}" class="hover:text-white transition">Cancellation Policy</a></li>
                </ul>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="Your email address" class="flex-1 min-w-0 rounded-xl bg-white/10 border border-white/15 px-3 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#6C4CF1]">
                    <button type="submit" class="rounded-xl bg-[#6C4CF1] px-4 py-2 text-sm font-semibold text-white hover:bg-[#5938df] transition">Join</button>
                </form>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 px-4 text-center text-xs text-slate-400">
            © {{ date('Y') }} SHOPNOVA Retail Pvt. Ltd. All rights reserved. Built with Laravel 12.
        </div>
    </footer>

    <x-toast />
    @stack('scripts')
</body>
</html>
