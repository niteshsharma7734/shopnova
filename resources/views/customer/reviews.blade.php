@extends('layouts.customer')

@section('title', 'My Reviews — SHOPNOVA')

@section('customer-content')
<div class="nova-card p-6">
    <h1 class="text-xl font-extrabold text-[#202334] mb-5">My Product Reviews</h1>
    @forelse($reviews as $review)
        <div class="py-4 border-b border-slate-100 last:border-0">
            <div class="flex items-center justify-between">
                <a href="{{ route('product.show', $review->product->slug) }}" class="font-bold text-sm text-[#6C4CF1]">{{ $review->product->name }}</a>
                <span class="text-xs font-bold text-[#FFBF47]">★ {{ $review->rating }}/5</span>
            </div>
            <p class="text-sm text-slate-600 mt-1">{{ $review->comment }}</p>
        </div>
    @empty
        <p class="text-sm text-slate-500">You have not reviewed any products yet.</p>
    @endforelse
</div>
@endsection
