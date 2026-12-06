@extends('layouts.admin')

@section('page_title', 'Categories Management')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.categories.create') }}" class="nova-btn-primary text-xs">+ Add Category</a>
</div>

<div class="nova-card overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#F5F6FA] text-xs uppercase text-slate-500">
            <tr>
                <th class="p-4">Category</th>
                <th class="p-4">Parent</th>
                <th class="p-4">Products</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($categories as $cat)
                <tr>
                    <td class="p-4 font-bold flex items-center gap-3">
                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="w-9 h-9 rounded-lg object-cover bg-[#F5F6FA]">
                        <span>{{ $cat->name }}</span>
                    </td>
                    <td class="p-4 text-slate-500">{{ $cat->parent?->name ?? '— Top Level —' }}</td>
                    <td class="p-4">{{ $cat->products_count }}</td>
                    <td class="p-4">{{ $cat->status ? 'Active' : 'Hidden' }}</td>
                    <td class="p-4 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-xs font-bold text-[#6C4CF1]">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Delete category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-[#FF6B6B]">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div>{{ $categories->links() }}</div>
@endsection
