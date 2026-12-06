@extends('layouts.storefront')

@section('title', $title.' — SHOPNOVA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="rounded-3xl bg-[#202334] text-white p-8 mb-8">
        <span class="inline-block px-3 py-1 rounded-full bg-[#FFBF47] text-[#202334] text-xs font-extrabold mb-2">{{ $badge }}</span>
        <h1 class="text-3xl font-extrabold">{{ $title }}</h1>
        <p class="text-sm text-slate-300 mt-1">{{ $subtitle }}</p>
    </div>

    @if($products->isEmpty())
        <x-empty-state />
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
