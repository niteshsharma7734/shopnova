@extends('layouts.admin')

@section('page_title', 'Payments Ledger')

@section('content')
<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr><th class="p-4">Order</th><th class="p-4">Method</th><th class="p-4">Gateway Payment ID</th><th class="p-4">Amount</th><th class="p-4">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($payments as $p)
                <tr>
                    <td class="p-4 font-bold"><a href="{{ route('admin.orders.show', $p->order) }}" class="text-[#6C4CF1]">{{ $p->order?->order_number }}</a></td>
                    <td class="p-4 uppercase text-xs font-bold">{{ $p->payment_method }}</td>
                    <td class="p-4 text-xs">{{ $p->gateway_payment_id ?? '—' }}</td>
                    <td class="p-4 font-bold">₹{{ number_format((float) $p->amount, 2) }}</td>
                    <td class="p-4 uppercase text-xs font-bold">{{ $p->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $payments->links() }}</div>
@endsection
