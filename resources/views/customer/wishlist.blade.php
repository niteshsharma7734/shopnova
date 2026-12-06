@extends('layouts.customer')

@section('title', 'My Wishlist — SHOPNOVA')

@section('customer-content')
<div class="nova-card p-6">
    <h1 class="text-xl font-extrabold text-[#202334] mb-5">My Wishlist</h1>

    @if($items->isEmpty())
        <x-empty-state title="Your wishlist is empty" message="Save products you love for quick checkout later." actionUrl="{{ route('shop') }}" />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($items as $item)
                <div class="border border-slate-200 rounded-2xl p-4 flex flex-col justify-between gap-3">
                    <a href="{{ route('product.show', $item->product->slug) }}" class="block aspect-square rounded-xl bg-[#F5F6FA] overflow-hidden">
                        <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                    </a>
                    <div>
                        <a href="{{ route('product.show', $item->product->slug) }}" class="font-bold text-sm text-[#202334] hover:text-[#6C4CF1]">{{ $item->product->name }}</a>
                        <p class="font-extrabold text-[#6C4CF1] mt-1">₹{{ number_format((float) $item->product->effective_price, 0) }}</p>
                    </div>
                    <div class="flex gap-2">
                        <form action="{{ route('account.wishlist.move-to-cart', $item) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="nova-btn-primary w-full text-xs py-2">Move to Cart</button>
                        </form>
                        <form action="{{ route('account.wishlist.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-xl bg-slate-100 text-xs font-bold text-[#FF6B6B]">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
