@extends('layouts.admin')

@section('page_title', 'Brands Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-4 nova-card p-6 space-y-4 h-fit">
        @csrf
        <h2 class="font-extrabold">Add Brand</h2>
        <input type="text" name="name" required placeholder="Brand Name" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
        <textarea name="description" rows="2" placeholder="Description" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm"></textarea>
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="text-xs">
        <input type="url" name="logo_url" placeholder="Or Live Logo/Image URL (https://...)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-xs">
        <label class="flex items-center gap-2 text-xs font-bold"><input type="checkbox" name="status" value="1" checked> Active</label>
        <button type="submit" class="nova-btn-primary w-full">Save Brand</button>
    </form>

    <div class="lg:col-span-8 nova-card overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
                <tr><th class="p-4">Brand</th><th class="p-4">Products</th><th class="p-4 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($brands as $brand)
                    <tr>
                        <td class="p-4 flex items-center gap-3 font-bold">
                            <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="w-9 h-9 rounded-lg object-cover bg-[#F5F6FA]">
                            <span>{{ $brand->name }}</span>
                        </td>
                        <td class="p-4">{{ $brand->products_count }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-[#FF6B6B]">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
