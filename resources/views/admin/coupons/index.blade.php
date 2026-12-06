@extends('layouts.admin')

@section('page_title', 'Coupons Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.coupons.store') }}" method="POST" class="lg:col-span-4 nova-card p-6 space-y-3 h-fit">
        @csrf
        <h2 class="font-extrabold">Create Coupon</h2>
        <input type="text" name="code" required placeholder="Code (e.g. SAVE20)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm uppercase">
        <input type="text" name="name" required placeholder="Coupon Name" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <select name="type" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <option value="percentage">Percentage (%)</option>
            <option value="fixed">Fixed Amount (₹)</option>
        </select>
        <div class="grid grid-cols-2 gap-2">
            <input type="number" step="0.01" name="value" required placeholder="Value" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <input type="number" step="0.01" name="min_cart_value" placeholder="Min Cart ₹" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="nova-btn-primary w-full">Save Coupon</button>
    </form>

    <div class="lg:col-span-8 nova-card overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
                <tr><th class="p-4">Code</th><th class="p-4">Discount</th><th class="p-4">Used</th><th class="p-4">Status</th><th class="p-4 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($coupons as $c)
                    <tr>
                        <td class="p-4 font-extrabold text-[#6C4CF1]">{{ $c->code }}</td>
                        <td class="p-4">{{ $c->type === 'percentage' ? $c->value.'%' : '₹'.$c->value }}</td>
                        <td class="p-4">{{ $c->used_count }}</td>
                        <td class="p-4">{{ $c->is_active ? 'Active' : 'Paused' }}</td>
                        <td class="p-4 text-right space-x-2">
                            <form action="{{ route('admin.coupons.toggle', $c) }}" method="POST" class="inline">@csrf @method('PATCH')<button class="text-xs font-bold text-[#6C4CF1]">Toggle</button></form>
                            <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-xs font-bold text-[#FF6B6B]">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
