<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SHOPNOVA Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F6FA] text-[#202334] min-h-screen flex" x-data="{ sidebarOpen: false }">

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#202334] text-slate-300 flex flex-col transition-transform duration-200 shrink-0"
    >
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#6C4CF1] text-white font-black flex items-center justify-center">S</div>
                <span class="font-extrabold text-white tracking-tight">SHOPNOVA <span class="text-[#27C99A] text-xs">ADMIN</span></span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto p-3 space-y-1 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
            </a>
            @if(auth()->user()->hasPermission('view-analytics'))
                <a href="{{ route('admin.analytics') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.analytics') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Analytics
                </a>
            @endif

            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Catalog</p>
            @if(auth()->user()->hasPermission('manage-products'))
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.products.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="box" class="w-4 h-4"></i> Products
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-categories'))
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.categories.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="folder-tree" class="w-4 h-4"></i> Categories
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-brands'))
                <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.brands.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="award" class="w-4 h-4"></i> Brands
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-inventory'))
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.inventory.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="warehouse" class="w-4 h-4"></i> Inventory
                </a>
            @endif

            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Sales & Customers</p>
            @if(auth()->user()->hasPermission('manage-orders'))
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.orders.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Orders
                </a>
                <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.payments.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="credit-card" class="w-4 h-4"></i> Payments
                </a>
                <a href="{{ route('admin.returns.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.returns.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Returns
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-coupons'))
                <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.coupons.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="ticket-percent" class="w-4 h-4"></i> Coupons
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-customers'))
                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.customers.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="users" class="w-4 h-4"></i> Customers
                </a>
            @endif

            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Content & System</p>
            @if(auth()->user()->hasPermission('manage-banners'))
                <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.banners.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="image" class="w-4 h-4"></i> Banners
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-reviews'))
                <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.reviews.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="message-square-quote" class="w-4 h-4"></i> Reviews
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-blogs'))
                <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.blogs.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="newspaper" class="w-4 h-4"></i> Blog
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-pages'))
                <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.pages.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="file-text" class="w-4 h-4"></i> CMS Pages
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-messages'))
                <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.messages.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="mail" class="w-4 h-4"></i> Messages
                </a>
                <a href="{{ route('admin.subscribers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.subscribers.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="bell-ring" class="w-4 h-4"></i> Subscribers
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-staff'))
                <a href="{{ route('admin.staff.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.staff.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="shield-check" class="w-4 h-4"></i> Staff & Roles
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage-settings'))
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.settings.*') ? 'bg-[#6C4CF1] text-white' : 'hover:bg-white/10' }}">
                    <i data-lucide="settings" class="w-4 h-4"></i> Settings
                </a>
            @endif
        </nav>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="text-lg font-extrabold text-[#202334]">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-[#F5F6FA] hover:bg-slate-200 transition">View Storefront</a>
                <a href="{{ route('admin.profile') }}" class="text-sm font-semibold text-[#6C4CF1]">{{ auth()->user()->name }}</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-[#FF6B6B] hover:underline">Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 space-y-6">
            @if(session('success'))
                <div class="rounded-xl bg-[#27C99A]/15 border border-[#27C99A]/40 text-[#12664d] px-4 py-3 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-[#FF6B6B]/15 border border-[#FF6B6B]/40 text-[#9c2424] px-4 py-3 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-xl bg-[#FF6B6B]/10 border border-[#FF6B6B]/30 text-[#9c2424] px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
