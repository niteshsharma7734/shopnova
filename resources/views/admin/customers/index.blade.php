@extends('layouts.admin')

@section('page_title', 'Customers Directory')

@section('content')
<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr><th class="p-4">Customer</th><th class="p-4">Email</th><th class="p-4">Orders</th><th class="p-4">Spent</th><th class="p-4 text-right">Action</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($customers as $cust)
                <tr>
                    <td class="p-4 font-bold">{{ $cust->name }}</td>
                    <td class="p-4 text-slate-500">{{ $cust->email }}</td>
                    <td class="p-4">{{ $cust->orders_count }}</td>
                    <td class="p-4 font-bold">₹{{ number_format((float) ($cust->orders_sum_total ?? 0), 2) }}</td>
                    <td class="p-4 text-right space-x-2">
                        <a href="{{ route('admin.customers.show', $cust) }}" class="text-xs font-bold text-[#6C4CF1]">View</a>
                        <form action="{{ route('admin.customers.toggle', $cust) }}" method="POST" class="inline">@csrf @method('PATCH')<button class="text-xs font-bold">{{ $cust->is_active ? 'Disable' : 'Enable' }}</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $customers->links() }}</div>
@endsection
