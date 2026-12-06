@extends('layouts.admin')

@section('page_title', 'Inventory Control')

@section('content')
<div class="flex gap-2">
    <a href="{{ route('admin.inventory.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold {{ !request()->boolean('low_stock') ? 'bg-[#6C4CF1] text-white' : 'bg-white' }}">All Stock</a>
    <a href="{{ route('admin.inventory.index', ['low_stock' => 1]) }}" class="px-4 py-2 rounded-xl text-xs font-bold {{ request()->boolean('low_stock') ? 'bg-[#FF6B6B] text-white' : 'bg-white' }}">Low Stock Only</a>
</div>

<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr><th class="p-4">Product</th><th class="p-4">SKU</th><th class="p-4">Stock & Alert</th><th class="p-4 text-right">Save</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($products as $p)
                <tr>
                    <td class="p-4 font-bold">{{ $p->name }}</td>
                    <td class="p-4 text-xs text-slate-500">{{ $p->sku }}</td>
                    <td class="p-4" colspan="2">
                        <form action="{{ route('admin.inventory.update', $p) }}" method="POST" class="flex items-center justify-end gap-3">
                            @csrf @method('PATCH')
                            <label class="text-xs">Qty <input type="number" name="stock_quantity" value="{{ $p->stock_quantity }}" class="w-20 rounded-lg bg-[#F5F6FA] border border-slate-200 px-2 py-1"></label>
                            <label class="text-xs">Threshold <input type="number" name="low_stock_threshold" value="{{ $p->low_stock_threshold }}" class="w-20 rounded-lg bg-[#F5F6FA] border border-slate-200 px-2 py-1"></label>
                            <button type="submit" class="nova-btn-dark text-xs py-1.5 px-3">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $products->links() }}</div>
@endsection
