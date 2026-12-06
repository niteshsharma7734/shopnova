@extends('layouts.admin')

@section('page_title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
<form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="nova-card p-6 max-w-2xl space-y-4">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div>
        <label class="text-xs font-bold text-slate-500 block mb-1">Category Name *</label>
        <input type="text" name="name" required value="{{ old('name', $category->name) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="text-xs font-bold text-slate-500 block mb-1">Parent Category</label>
        <select name="parent_id" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
            <option value="">None (Top-level)</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-xs font-bold text-slate-500 block mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label class="text-xs font-bold text-slate-500 block">Category Image (File or Live URL)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="text-xs">
            <input type="url" name="image_url" value="{{ old('image_url', str_starts_with((string) $category->image, 'http') ? $category->image : '') }}" placeholder="https://images.unsplash.com/..." class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-xs">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-bold text-slate-500 block">Category Banner (File or Live URL)</label>
            <input type="file" name="banner" accept="image/jpeg,image/png,image/webp" class="text-xs">
            <input type="url" name="banner_url" value="{{ old('banner_url', str_starts_with((string) $category->banner, 'http') ? $category->banner : '') }}" placeholder="https://images.unsplash.com/..." class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-xs">
        </div>
    </div>
    <div class="flex items-center gap-6 text-xs font-bold">
        <label class="flex items-center gap-2"><input type="checkbox" name="status" value="1" @checked(old('status', $category->status))> Active</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured))> Featured</label>
    </div>
    <button type="submit" class="nova-btn-primary">Save Category</button>
</form>
@endsection
