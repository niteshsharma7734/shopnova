@extends('layouts.customer')

@section('title', 'Return Requests — SHOPNOVA')

@section('customer-content')
<div class="nova-card p-6">
    <h1 class="text-xl font-extrabold text-[#202334] mb-5">My Return Requests</h1>
    @forelse($returns as $ret)
        <div class="py-4 border-b border-slate-100 last:border-0 flex flex-wrap items-center justify-between gap-3 text-sm">
            <div>
                <p class="font-extrabold text-[#202334]">{{ $ret->return_number }} — Order {{ $ret->order->order_number }}</p>
                <p class="text-xs text-slate-500">{{ $ret->reason }} • {{ $ret->created_at->format('d M Y') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase">{{ $ret->status }}</span>
        </div>
    @empty
        <p class="text-sm text-slate-500">No return requests submitted.</p>
    @endforelse
</div>
@endsection
