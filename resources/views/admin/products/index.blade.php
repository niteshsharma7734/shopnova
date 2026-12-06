@extends('layouts.admin')

@section('page_title', 'Products Management')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or SKU..." class="rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-sm">
        <select name="category_id" class="rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="nova-btn-dark">Filter</button>
    </form>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.products.export') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold hover:bg-slate-50">Export CSV</a>
        <a href="{{ route('admin.products.create') }}" class="nova-btn-primary text-xs">+ Add Product</a>
    </div>
</div>

{{-- Bulk CSV Import --}}
<form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data" class="nova-card p-4 flex flex-wrap items-center gap-3 text-xs">
    @csrf
    <strong class="text-[#202334]">Bulk CSV Import:</strong>
    <input type="file" name="csv_file" accept=".csv" required class="text-xs">
    <button type="submit" class="nova-btn-dark text-xs py-1.5 px-3">Upload & Import</button>
</form>

<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr>
                <th class="p-4">Product</th>
                <th class="p-4">SKU</th>
                <th class="p-4">Category</th>
                <th class="p-4">Price</th>
                <th class="p-4">Stock</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($products as $product)
                <tr>
                    <td class="p-4 flex items-center gap-3">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover bg-[#F5F6FA]">
                        <span class="font-bold text-[#202334]">{{ $product->name }}</span>
                    </td>
                    <td class="p-4 text-xs text-slate-500">{{ $product->sku }}</td>
                    <td class="p-4">{{ $product->category?->name }}</td>
                    <td class="p-4 font-bold">₹{{ number_format((float) $product->effective_price, 0) }}</td>
                    <td class="p-4">{{ $product->stock_quantity }}</td>
                    <td class="p-4"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $product->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($product->status) }}</span></td>
                    <td class="p-4 text-right space-x-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-bold text-[#6C4CF1] hover:underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Move product to trash?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-[#FF6B6B] hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div>{{ $products->links() }}</div>
@endsection
