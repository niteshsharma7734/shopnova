@extends('layouts.storefront')

@section('title', ($category->seo_title ?: $category->name).' — SHOPNOVA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="rounded-3xl bg-[#202334] text-white p-8 sm:p-10 mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#27C99A] mb-1">
                {{ $category->parent ? $category->parent->name.' / ' : '' }}Department
            </p>
            <h1 class="text-3xl font-extrabold">{{ $category->name }}</h1>
            <p class="text-sm text-slate-300 mt-2 max-w-2xl">{{ $category->description }}</p>
        </div>
        @if($category->activeChildren->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                @foreach($category->activeChildren as $child)
                    <a href="{{ route('category.show', $child->slug) }}" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-[#6C4CF1] text-xs font-bold transition">
                        {{ $child->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if($products->isEmpty())
        <x-empty-state title="No products in this category yet" />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</div>
@endsection
