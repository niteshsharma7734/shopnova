@extends('layouts.admin')

@section('page_title', 'Customer: '.$customer->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="nova-card p-6 space-y-2 text-sm">
        <h2 class="font-extrabold text-base mb-2">Customer Profile</h2>
        <p><strong>Name:</strong> {{ $customer->name }}</p>
        <p><strong>Email:</strong> {{ $customer->email }}</p>
        <p><strong>Phone:</strong> {{ $customer->phone ?? '—' }}</p>
        <p><strong>Status:</strong> {{ $customer->is_active ? 'Active' : 'Disabled' }}</p>
    </div>
    <div class="nova-card p-6">
        <h2 class="font-extrabold text-base mb-3">Recent Orders</h2>
        @foreach($customer->orders as $o)
            <div class="py-2 border-b border-slate-100 flex justify-between text-sm">
                <a href="{{ route('admin.orders.show', $o) }}" class="font-bold text-[#6C4CF1]">{{ $o->order_number }}</a>
                <span>₹{{ number_format((float) $o->total, 2) }} ({{ $o->status_label }})</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
