@extends('layouts.admin')

@section('page_title', 'Order '.$order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-6">
        <div class="nova-card p-6 space-y-4">
            <h2 class="font-extrabold">Line Items</h2>
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                    <div>
                        <p class="font-bold">{{ $item->product_name }} {{ $item->variant_name ? "({$item->variant_name})" : '' }}</p>
                        <p class="text-xs text-slate-500">SKU: {{ $item->sku }} • Qty: {{ $item->quantity }}</p>
                    </div>
                    <span class="font-extrabold">₹{{ number_format((float) $item->line_total, 2) }}</span>
                </div>
            @endforeach
            <div class="text-right space-y-1 text-sm pt-2">
                <p>Subtotal: <strong>₹{{ number_format((float) $order->subtotal, 2) }}</strong></p>
                <p>Discount: <strong>-₹{{ number_format((float) $order->discount_amount, 2) }}</strong></p>
                <p>Tax (GST): <strong>₹{{ number_format((float) $order->tax_amount, 2) }}</strong></p>
                <p>Shipping: <strong>₹{{ number_format((float) $order->shipping_amount, 2) }}</strong></p>
                <p class="text-lg font-black">Grand Total: ₹{{ number_format((float) $order->total, 2) }}</p>
            </div>
        </div>

        <div class="nova-card p-6">
            <h2 class="font-extrabold mb-3">Status History</h2>
            @foreach($order->statusHistories as $h)
                <div class="py-2 border-b border-slate-100 text-xs">
                    <strong>{{ strtoupper($h->to_status) }}</strong> — {{ $h->comment }} ({{ $h->created_at->format('d M Y, h:i A') }})
                </div>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-4 space-y-6">
        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="nova-card p-5 space-y-3">
            @csrf @method('PATCH')
            <h3 class="font-extrabold text-sm">Update Order Status</h3>
            <select name="status" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                @foreach(config('shopnova.order_statuses') as $k => $v)
                    <option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <input type="text" name="comment" placeholder="Optional note" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <button type="submit" class="nova-btn-primary w-full text-xs">Save Status</button>
        </form>

        <form action="{{ route('admin.orders.shipment', $order) }}" method="POST" class="nova-card p-5 space-y-3">
            @csrf
            <h3 class="font-extrabold text-sm">Shipment Tracking</h3>
            <input type="text" name="carrier" required value="{{ $order->shipment?->carrier }}" placeholder="Carrier (e.g. BlueDart)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <input type="text" name="tracking_number" required value="{{ $order->shipment?->tracking_number }}" placeholder="Tracking #" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <select name="status" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                @foreach(['label_created', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered'] as $st)
                    <option value="{{ $st }}" @selected($order->shipment?->status === $st)>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="nova-btn-dark w-full text-xs">Save Shipment</button>
        </form>

        @if($order->payment_method === 'cod' && $order->payment_status === 'pending')
            <form action="{{ route('admin.orders.collect-cod', $order) }}" method="POST" class="nova-card p-5">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#27C99A] text-[#202334] text-xs font-extrabold">Mark COD Collected</button>
            </form>
        @endif

        @if($order->payment_status === 'paid' && auth()->user()->hasPermission('process-refunds'))
            <form action="{{ route('admin.orders.refund', $order) }}" method="POST" class="nova-card p-5 space-y-3">
                @csrf
                <h3 class="font-extrabold text-sm text-[#FF6B6B]">Issue Refund</h3>
                <input type="number" step="0.01" name="amount" value="{{ $order->total }}" max="{{ $order->total }}" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <input type="text" name="reason" required placeholder="Refund reason" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FF6B6B] text-white text-xs font-bold">Process Refund</button>
            </form>
        @endif
    </div>
</div>
@endsection
