@extends('layouts.customer')

@section('title', 'Order '.$order->order_number.' — SHOPNOVA')

@section('customer-content')
<div class="space-y-6">
    <div class="nova-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#202334]">Order {{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }} • Payment: {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('orders.track', $order->order_number) }}" class="nova-btn-primary text-xs px-4 py-2">Track Shipment</a>
            <a href="{{ route('account.orders.invoice', $order) }}" class="nova-btn-dark text-xs px-4 py-2">Download Invoice</a>
        </div>
    </div>

    <div class="nova-card p-6 space-y-4">
        <h2 class="font-extrabold text-[#202334]">Items Ordered</h2>
        @foreach($order->items as $item)
            <div class="flex items-center justify-between gap-4 text-sm py-2 border-b border-slate-100 last:border-0">
                <div class="flex items-center gap-3">
                    <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-cover bg-[#F5F6FA]">
                    <div>
                        <p class="font-bold text-[#202334]">{{ $item->product_name }}</p>
                        <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} × ₹{{ number_format((float) $item->unit_price, 2) }}</p>
                    </div>
                </div>
                <span class="font-extrabold">₹{{ number_format((float) $item->line_total, 2) }}</span>
            </div>
        @endforeach

        <div class="pt-3 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs font-bold uppercase text-slate-400 mb-1">Shipping Address</p>
                <p class="font-bold">{{ $order->shipping_name }}</p>
                <p class="text-slate-600 text-xs">{{ $order->shipping_address_line_1 }} {{ $order->shipping_address_line_2 }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pin_code }}</p>
            </div>
            <div class="space-y-1 text-right">
                <p>Subtotal: <strong>₹{{ number_format((float) $order->subtotal, 2) }}</strong></p>
                <p>Discount: <strong>-₹{{ number_format((float) $order->discount_amount, 2) }}</strong></p>
                <p>GST: <strong>₹{{ number_format((float) $order->tax_amount, 2) }}</strong></p>
                <p>Shipping: <strong>₹{{ number_format((float) $order->shipping_amount, 2) }}</strong></p>
                <p class="text-lg font-black text-[#202334]">Grand Total: ₹{{ number_format((float) $order->total, 2) }}</p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-4">
        @if($order->canBeCancelled())
            <form action="{{ route('account.orders.cancel', $order) }}" method="POST" class="nova-card p-5 flex-1 space-y-3">
                @csrf
                <h3 class="font-extrabold text-sm text-[#FF6B6B]">Cancel Order</h3>
                <input type="text" name="reason" placeholder="Reason for cancellation (optional)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#FF6B6B] text-white text-xs font-bold">Cancel This Order</button>
            </form>
        @endif

        @if($order->canRequestReturn())
            <form action="{{ route('account.orders.return', $order) }}" method="POST" class="nova-card p-5 flex-1 space-y-3">
                @csrf
                <h3 class="font-extrabold text-sm text-[#202334]">Request Return</h3>
                <input type="text" name="reason" required placeholder="Return reason (e.g., Damaged, Size mismatch)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <textarea name="details" rows="2" placeholder="Additional details..." class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm"></textarea>
                <button type="submit" class="nova-btn-dark text-xs">Submit Return Request</button>
            </form>
        @endif
    </div>
</div>
@endsection
