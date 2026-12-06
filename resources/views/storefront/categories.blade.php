@extends('layouts.storefront')

@section('title', 'All Categories — SHOPNOVA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold text-[#202334] mb-2">Shop by Category</h1>
    <p class="text-slate-500 text-sm mb-8">Browse all parent departments and specialized collections.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
            <div class="nova-card p-6">
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-16 h-16 rounded-xl object-cover bg-[#F5F6FA]">
                    <div>
                        <a href="{{ route('category.show', $category->slug) }}" class="text-lg font-extrabold text-[#202334] hover:text-[#6C4CF1]">{{ $category->name }}</a>
                        <p class="text-xs text-slate-500">{{ $category->activeChildren->count() }} subcategories</p>
                    </div>
                </div>
                <p class="text-sm text-slate-600 mb-4">{{ $category->description }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($category->activeChildren as $child)
                        <a href="{{ route('category.show', $child->slug) }}" class="px-3 py-1.5 rounded-xl bg-[#F5F6FA] hover:bg-[#6C4CF1] hover:text-white text-xs font-semibold transition">
                            {{ $child->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
