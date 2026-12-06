@extends('layouts.customer')

@section('title', 'My Account — SHOPNOVA')

@section('customer-content')
<div class="space-y-6">
    <div class="rounded-3xl bg-[#202334] text-white p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#27C99A]">Customer Hub</p>
            <h1 class="text-2xl font-extrabold mt-1">Hello, {{ $user->name }}!</h1>
            <p class="text-sm text-slate-300 mt-0.5">Manage your orders, wishlist, saved Indian addresses, and returns.</p>
        </div>
        <a href="{{ route('shop') }}" class="nova-btn-primary">Continue Shopping</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="nova-card p-5">
            <p class="text-xs font-bold text-slate-400">Total Orders</p>
            <p class="text-2xl font-black text-[#202334] mt-1">{{ $stats['total_orders'] }}</p>
        </div>
        <div class="nova-card p-5">
            <p class="text-xs font-bold text-slate-400">Active Orders</p>
            <p class="text-2xl font-black text-[#6C4CF1] mt-1">{{ $stats['active_orders'] }}</p>
        </div>
        <div class="nova-card p-5">
            <p class="text-xs font-bold text-slate-400">Wishlist Items</p>
            <p class="text-2xl font-black text-[#FF6B6B] mt-1">{{ $stats['wishlist_count'] }}</p>
        </div>
        <div class="nova-card p-5">
            <p class="text-xs font-bold text-slate-400">Saved Addresses</p>
            <p class="text-2xl font-black text-[#27C99A] mt-1">{{ $stats['addresses_count'] }}</p>
        </div>
    </div>

    <div class="nova-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-extrabold text-[#202334]">Recent Orders</h2>
            <a href="{{ route('account.orders') }}" class="text-xs font-bold text-[#6C4CF1] hover:underline">View All →</a>
        </div>
        @if($recentOrders->isEmpty())
            <p class="text-sm text-slate-500">You have not placed any orders yet.</p>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($recentOrders as $order)
                    <div class="py-3.5 flex flex-wrap items-center justify-between gap-3 text-sm">
                        <div>
                            <a href="{{ route('account.orders.show', $order) }}" class="font-extrabold text-[#202334] hover:text-[#6C4CF1]">{{ $order->order_number }}</a>
                            <p class="text-xs text-slate-500">{{ $order->created_at->format('d M Y') }} • {{ $order->items->count() }} item(s)</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status_badge_color }}">{{ $order->status_label }}</span>
                            <span class="font-extrabold">₹{{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
