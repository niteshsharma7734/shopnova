@extends('layouts.admin')

@section('page_title', 'Homepage Banners')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-4 nova-card p-6 space-y-3 h-fit">
        @csrf
        <h2 class="font-extrabold">Add Banner</h2>
        <input type="text" name="title" required placeholder="Headline" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <input type="text" name="subtitle" placeholder="Subtitle" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <input type="text" name="badge" placeholder="Badge (e.g. FLASH SALE)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <select name="location" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
            <option value="hero">Hero Slider</option>
            <option value="promo">Promotional Banner</option>
            <option value="instagram">Instagram Gallery</option>
        </select>
        <input type="text" name="button_text" placeholder="Button Label" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <input type="text" name="button_url" placeholder="/deals" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="text-xs">
        <input type="url" name="image_url" placeholder="Or Live Banner URL (https://...)" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-xs">
        <button type="submit" class="nova-btn-primary w-full">Upload Banner</button>
    </form>

    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($banners as $b)
            <div class="nova-card p-4 space-y-3">
                <img src="{{ $b->image_url }}" alt="{{ $b->title }}" class="w-full h-32 object-cover rounded-xl bg-[#202334]">
                <div>
                    <span class="text-[10px] font-extrabold uppercase text-[#6C4CF1]">{{ $b->location }}</span>
                    <p class="font-bold text-sm">{{ $b->title }}</p>
                </div>
                <div class="flex justify-between text-xs font-bold">
                    <form action="{{ route('admin.banners.toggle', $b) }}" method="POST">@csrf @method('PATCH')<button>{{ $b->is_active ? 'Active' : 'Hidden' }}</button></form>
                    <form action="{{ route('admin.banners.destroy', $b) }}" method="POST">@csrf @method('DELETE')<button class="text-[#FF6B6B]">Delete</button></form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
