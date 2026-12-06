@extends('layouts.storefront')

@section('title', 'Shopping Cart — SHOPNOVA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold text-[#202334] mb-6">Your Shopping Cart</h1>

    @if($cart->items->isEmpty())
        <x-empty-state title="Your cart is empty" message="Explore our trending electronics, fashion, and home essentials." actionText="Continue Shopping" actionUrl="{{ route('shop') }}" />
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-4">
                @foreach($cart->items as $item)
                    <div class="nova-card p-4 sm:p-5 flex flex-col sm:flex-row items-center gap-4">
                        <a href="{{ route('product.show', $item->product->slug) }}" class="w-24 h-24 rounded-xl bg-[#F5F6FA] overflow-hidden shrink-0">
                            <img src="{{ $item->variant ? $item->variant->image_url : $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('product.show', $item->product->slug) }}" class="font-extrabold text-[#202334] hover:text-[#6C4CF1]">{{ $item->product->name }}</a>
                            @if($item->variant)
                                <p class="text-xs font-semibold text-[#6C4CF1] mt-0.5">{{ $item->variant->name }}</p>
                            @endif
                            <p class="text-sm font-bold text-slate-600 mt-1">₹{{ number_format((float) $item->current_unit_price, 2) }} each</p>
                        </div>

                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="50" class="w-16 rounded-xl bg-[#F5F6FA] border border-slate-200 px-2.5 py-2 text-center text-sm font-bold">
                            <button type="submit" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold">Update</button>
                        </form>

                        <div class="text-right">
                            <p class="text-lg font-extrabold text-[#202334]">₹{{ number_format((float) $item->line_total, 2) }}</p>
                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-[#FF6B6B] hover:underline">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-4 space-y-4">
                {{-- Coupon Card --}}
                <div class="nova-card p-5">
                    <h3 class="font-extrabold text-sm text-[#202334] mb-3">Apply Coupon Code</h3>
                    @if($cart->coupon_code)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#27C99A]/15 text-[#137b5b] text-sm font-bold">
                            <span>Applied: {{ $cart->coupon_code }}</span>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-[#FF6B6B] hover:underline">Remove</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Try NOVA10" class="flex-1 rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm uppercase">
                            <button type="submit" class="nova-btn-dark px-4">Apply</button>
                        </form>
                    @endif
                </div>

                {{-- Order Summary --}}
                <div class="nova-card p-6 space-y-3">
                    <h3 class="font-extrabold text-lg text-[#202334] mb-2">Order Summary</h3>
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-bold text-[#202334]">₹{{ number_format((float) $totals['subtotal'], 2) }}</span>
                    </div>
                    @if((float) $totals['discount'] > 0)
                        <div class="flex justify-between text-sm text-[#148765]">
                            <span>Coupon Discount</span>
                            <span class="font-bold">-₹{{ number_format((float) $totals['discount'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Estimated GST</span>
                        <span class="font-bold text-[#202334]">₹{{ number_format((float) $totals['tax'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Shipping ({{ $totals['shipping_method']?->name ?? 'Standard' }})</span>
                        <span class="font-bold text-[#202334]">{{ (float) $totals['shipping'] === 0.0 ? 'FREE' : '₹'.number_format((float) $totals['shipping'], 2) }}</span>
                    </div>
                    <div class="pt-3 border-t border-slate-200 flex justify-between text-lg font-black text-[#202334]">
                        <span>Total</span>
                        <span>₹{{ number_format((float) $totals['total'], 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="nova-btn-primary w-full py-3.5 mt-3">
                        Proceed to Checkout →
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
