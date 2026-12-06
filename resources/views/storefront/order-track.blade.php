@extends('layouts.storefront')

@section('title', 'Track Order '.$order->order_number.' — SHOPNOVA')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="nova-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Order Tracking</p>
            <h1 class="text-2xl font-extrabold text-[#202334]">{{ $order->order_number }}</h1>
            <p class="text-sm text-slate-500">Estimated Delivery: {{ $order->estimated_delivery_date?->format('d M Y') ?? '3–5 Business Days' }}</p>
        </div>
        <span class="px-4 py-1.5 rounded-full text-xs font-extrabold {{ $order->status_badge_color }}">
            {{ $order->status_label }}
        </span>
    </div>

    @if($order->shipment)
        <div class="nova-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-slate-400">Carrier & Tracking</p>
                <p class="font-extrabold text-[#202334]">{{ $order->shipment->carrier }} — {{ $order->shipment->tracking_number }}</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#6C4CF1]/10 text-[#6C4CF1] text-xs font-bold uppercase">{{ str_replace('_', ' ', $order->shipment->status) }}</span>
        </div>
    @endif

    <div class="nova-card p-6">
        <h2 class="text-lg font-extrabold text-[#202334] mb-4">Status Timeline</h2>
        <div class="space-y-4">
            @foreach($order->statusHistories as $history)
                <div class="flex items-start gap-3">
                    <div class="w-3 h-3 rounded-full bg-[#6C4CF1] mt-1.5 shrink-0"></div>
                    <div>
                        <p class="font-bold text-sm text-[#202334]">{{ config('shopnova.order_statuses.'.$history->to_status, ucfirst($history->to_status)) }}</p>
                        <p class="text-xs text-slate-500">{{ $history->comment }} • {{ $history->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
