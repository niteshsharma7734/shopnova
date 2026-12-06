@extends('layouts.storefront')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-3">
            <div class="nova-card p-5 sticky top-28">
                <div class="flex items-center gap-3 pb-4 mb-4 border-b border-slate-100">
                    <div class="w-11 h-11 rounded-xl bg-[#6C4CF1] text-white font-extrabold flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-[#202334] truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <nav class="space-y-1 text-sm font-semibold">
                    @php
                        $links = [
                            ['account.dashboard', 'layout-dashboard', 'Overview'],
                            ['account.orders', 'package', 'My Orders'],
                            ['account.wishlist', 'heart', 'Wishlist'],
                            ['account.addresses', 'map-pin', 'Address Book'],
                            ['account.reviews', 'star', 'My Reviews'],
                            ['account.returns', 'rotate-ccw', 'Return Requests'],
                            ['account.profile', 'user-cog', 'Profile & Password'],
                        ];
                    @endphp
                    @foreach($links as [$route, $icon, $label])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs($route.'*') ? 'bg-[#6C4CF1] text-white' : 'text-slate-700 hover:bg-[#F5F6FA]' }}">
                            <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                    <form action="{{ route('logout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[#FF6B6B] hover:bg-[#FF6B6B]/10 transition">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <div class="lg:col-span-9">
            @yield('customer-content')
        </div>
    </div>
</div>
@endsection
