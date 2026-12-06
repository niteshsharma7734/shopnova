@extends('layouts.admin')

@section('page_title', 'Orders Management')

@section('content')
<form method="GET" class="flex flex-wrap gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Order # or customer..." class="rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-sm">
    <select name="status" class="rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm">
        <option value="">All Statuses</option>
        @foreach(config('shopnova.order_statuses') as $k => $v)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button type="submit" class="nova-btn-dark">Filter</button>
</form>

<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr><th class="p-4">Order #</th><th class="p-4">Customer</th><th class="p-4">Payment</th><th class="p-4">Status</th><th class="p-4 text-right">Total</th><th class="p-4 text-right">Action</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($orders as $o)
                <tr>
                    <td class="p-4 font-extrabold text-[#6C4CF1]">{{ $o->order_number }}</td>
                    <td class="p-4">{{ $o->shipping_name }}<div class="text-xs text-slate-400">{{ $o->shipping_city }}</div></td>
                    <td class="p-4 text-xs font-bold uppercase">{{ $o->payment_method }} ({{ $o->payment_status }})</td>
                    <td class="p-4"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $o->status_badge_color }}">{{ $o->status_label }}</span></td>
                    <td class="p-4 text-right font-extrabold">₹{{ number_format((float) $o->total, 2) }}</td>
                    <td class="p-4 text-right"><a href="{{ route('admin.orders.show', $o) }}" class="text-xs font-bold text-[#6C4CF1] hover:underline">Manage</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $orders->links() }}</div>
@endsection
