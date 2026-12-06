@extends('layouts.storefront')

@section('title', $brand->name.' Official Store — SHOPNOVA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="nova-card p-6 sm:p-8 mb-8 flex flex-col sm:flex-row items-center gap-6">
        <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="w-20 h-20 rounded-2xl object-cover shrink-0 bg-[#F5F6FA]">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">{{ $brand->name }}</h1>
            <p class="text-sm text-slate-600 mt-1">{{ $brand->description }}</p>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
    <div class="mt-8">{{ $products->links() }}</div>
</div>
@endsection
