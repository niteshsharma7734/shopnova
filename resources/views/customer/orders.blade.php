@extends('layouts.customer')

@section('title', 'My Orders — SHOPNOVA')

@section('customer-content')
<div class="nova-card p-6">
    <h1 class="text-xl font-extrabold text-[#202334] mb-5">My Orders</h1>

    @if($orders->isEmpty())
        <x-empty-state title="No orders placed yet" actionUrl="{{ route('shop') }}" />
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="p-4 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <a href="{{ route('account.orders.show', $order) }}" class="font-extrabold text-[#202334] hover:text-[#6C4CF1]">{{ $order->order_number }}</a>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $order->created_at->format('d M Y, h:i A') }} • {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status_badge_color }}">{{ $order->status_label }}</span>
                        <span class="font-extrabold text-[#202334]">₹{{ number_format((float) $order->total, 2) }}</span>
                        <a href="{{ route('account.orders.show', $order) }}" class="px-3 py-1.5 rounded-xl bg-[#F5F6FA] text-xs font-bold hover:bg-[#6C4CF1] hover:text-white transition">Details</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
