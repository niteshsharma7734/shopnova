@extends('layouts.storefront')

@section('title', 'Order Confirmed — SHOPNOVA')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="nova-card p-8 sm:p-10 text-center space-y-5">
        <div class="w-16 h-16 rounded-2xl bg-[#27C99A]/20 text-[#148765] flex items-center justify-center mx-auto">
            <i data-lucide="check-circle-2" class="w-9 h-9"></i>
        </div>
        <div>
            <span class="px-3 py-1 rounded-full bg-[#6C4CF1]/10 text-[#6C4CF1] text-xs font-extrabold">{{ $order->order_number }}</span>
            <h1 class="text-3xl font-extrabold text-[#202334] mt-3">Thank You for Your Order!</h1>
            <p class="text-sm text-slate-500 mt-1">
                Payment Method: <strong>{{ strtoupper($order->payment_method) }}</strong> • Status: <strong>{{ $order->status_label }}</strong>
            </p>
        </div>

        <div class="text-left p-5 rounded-2xl bg-[#F5F6FA] space-y-2 text-sm">
            @foreach($order->items as $item)
                <div class="flex justify-between">
                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <span class="font-bold">₹{{ number_format((float) $item->line_total, 2) }}</span>
                </div>
            @endforeach
            <div class="pt-2 border-t border-slate-200 flex justify-between font-black text-base text-[#202334]">
                <span>Total Paid / Payable</span>
                <span>₹{{ number_format((float) $order->total, 2) }}</span>
            </div>
        </div>

        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="{{ route('orders.track', $order->order_number) }}" class="nova-btn-primary">Track Order</a>
            @auth
                <a href="{{ route('account.orders.invoice', $order) }}" class="nova-btn-dark">Download GST Invoice</a>
            @endauth
            <a href="{{ route('shop') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-sm font-bold hover:bg-slate-200">Continue Shopping</a>
        </div>
    </div>
</div>
@endsection
