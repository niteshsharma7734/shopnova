@extends('layouts.admin')

@section('page_title', 'Blog Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-5 nova-card p-6 space-y-3 h-fit">
        @csrf
        <h2 class="font-extrabold">Publish Article</h2>
        <input type="text" name="title" required placeholder="Article Title" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <select name="blog_category_id" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <input type="text" name="excerpt" placeholder="Short summary" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <textarea name="content" rows="5" required placeholder="HTML or text article body" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm"></textarea>
        <select name="status" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>
        <input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp" class="text-xs">
        <input type="url" name="featured_image_url" placeholder="Or Live Featured Image URL (https://...)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-xs">
        <button type="submit" class="nova-btn-primary w-full">Save Post</button>
    </form>

    <div class="lg:col-span-7 nova-card p-6 space-y-3">
        @foreach($blogs as $b)
            <div class="flex items-center justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                <div>
                    <p class="font-bold text-sm">{{ $b->title }}</p>
                    <p class="text-xs text-slate-400">{{ $b->category?->name }} • {{ ucfirst($b->status) }}</p>
                </div>
                <form action="{{ route('admin.blogs.destroy', $b) }}" method="POST">@csrf @method('DELETE')<button class="text-xs font-bold text-[#FF6B6B]">Delete</button></form>
            </div>
        @endforeach
    </div>
</div>
@endsection
