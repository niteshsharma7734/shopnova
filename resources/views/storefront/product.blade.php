@extends('layouts.storefront')

@section('title', $product->seo_title ?: $product->name.' — SHOPNOVA')
@section('meta_description', $product->seo_description ?: $product->short_description)

@push('head')
<script type="application/ld+json">
{!! json_encode([
    chr(64).'context' => 'https://schema.org/',
    chr(64).'type' => 'Product',
    'name' => $product->name,
    'sku' => $product->sku,
    'description' => $product->short_description,
    'brand' => [chr(64).'type' => 'Brand', 'name' => $product->brand?->name ?? 'SHOPNOVA'],
    'offers' => [
        chr(64).'type' => 'Offer',
        'priceCurrency' => 'INR',
        'price' => $product->effective_price,
        'availability' => 'https://schema.org/'.($product->stock_quantity > 0 ? 'InStock' : 'OutOfStock'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="text-xs font-semibold text-slate-500 flex items-center gap-2 mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#6C4CF1]">Home</a>
        <span>/</span>
        @if($product->category?->parent)
            <a href="{{ route('category.show', $product->category->parent->slug) }}" class="hover:text-[#6C4CF1]">{{ $product->category->parent->name }}</a>
            <span>/</span>
        @endif
        @if($product->category)
            <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-[#6C4CF1]">{{ $product->category->name }}</a>
            <span>/</span>
        @endif
        <span class="text-[#202334] truncate">{{ $product->name }}</span>
    </nav>

    <div
        class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        x-data="{
            activeImg: '{{ $product->primary_image_url }}',
            selectedVariantId: {{ $product->activeVariants->first()?->id ?? 'null' }},
            price: '{{ number_format((float) ($product->activeVariants->first()?->effective_price ?? $product->effective_price), 0) }}',
            qty: 1,
            selectVariant(id, priceFormatted) {
                this.selectedVariantId = id;
                this.price = priceFormatted;
            }
        }"
    >
        {{-- Gallery --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="nova-card aspect-square overflow-hidden bg-white p-2">
                <img :src="activeImg" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-xl">
            </div>
            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($product->images as $img)
                        <button type="button" @click="activeImg = '{{ $img->url }}'" class="nova-card p-1.5 aspect-square overflow-hidden hover:border-[#6C4CF1]">
                            <img src="{{ $img->url }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full h-full object-cover rounded-lg">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info & Purchase Box --}}
        <div class="lg:col-span-6 space-y-5">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    @if($product->brand)
                        <a href="{{ route('brand.show', $product->brand->slug) }}" class="px-3 py-1 rounded-full bg-[#6C4CF1]/10 text-[#6C4CF1] text-xs font-extrabold">{{ $product->brand->name }}</a>
                    @endif
                    <span class="text-xs font-semibold text-slate-400">SKU: {{ $product->sku }}</span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-[#202334]">{{ $product->name }}</h1>
                @if($product->rating_count > 0)
                    <div class="flex items-center gap-2 mt-2 text-sm">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FFBF47]/20 text-[#202334] font-bold">
                            ★ {{ number_format((float) $product->rating_avg, 1) }}
                        </span>
                        <span class="text-slate-500">{{ $product->rating_count }} verified review(s)</span>
                    </div>
                @endif
            </div>

            <div class="nova-card p-5 space-y-4">
                <div class="flex items-baseline gap-3">
                    <span class="text-3xl font-black text-[#202334]">₹<span x-text="price"></span></span>
                    @if($product->discount_percentage > 0)
                        <span class="text-lg text-slate-400 line-through">₹{{ number_format((float) $product->regular_price, 0) }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#FF6B6B] text-white text-xs font-bold">SAVE {{ $product->discount_percentage }}%</span>
                    @endif
                </div>
                <p class="text-xs font-semibold {{ $product->stock_quantity > 0 ? 'text-[#138562]' : 'text-[#FF6B6B]' }}">
                    {{ $product->stock_quantity > 0 ? "In Stock ({$product->stock_quantity} available) • Ships within 24 hrs" : 'Currently Out of Stock' }}
                </p>

                <p class="text-sm text-slate-600 leading-relaxed">{{ $product->short_description }}</p>

                @if($product->activeVariants->isNotEmpty())
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Choose Option / Variant</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->activeVariants as $variant)
                                <button
                                    type="button"
                                    @click="selectVariant({{ $variant->id }}, '{{ number_format((float) $variant->effective_price, 0) }}')"
                                    :class="selectedVariantId === {{ $variant->id }} ? 'border-[#6C4CF1] bg-[#6C4CF1]/10 text-[#6C4CF1]' : 'border-slate-200 bg-white text-[#202334]'"
                                    class="px-3.5 py-2 rounded-xl border-2 text-xs font-bold flex items-center gap-2 transition"
                                >
                                    @if($variant->color_hex)
                                        <span class="w-3.5 h-3.5 rounded-full border border-slate-300" style="background-color: {{ $variant->color_hex }};"></span>
                                    @endif
                                    <span>{{ $variant->name }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <div class="inline-flex items-center rounded-xl border border-slate-200 bg-[#F5F6FA]">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="px-3.5 py-2.5 font-bold">-</button>
                        <input type="number" x-model="qty" min="1" max="50" class="w-12 text-center bg-transparent text-sm font-bold outline-none">
                        <button type="button" @click="qty = Math.min(50, qty + 1)" class="px-3.5 py-2.5 font-bold">+</button>
                    </div>

                    @if($product->stock_quantity > 0)
                        <button
                            type="button"
                            @click="addToCartAjax({{ $product->id }}, selectedVariantId, qty)"
                            class="nova-btn-primary flex-1 py-3"
                        >
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            <span>Add to Cart</span>
                        </button>
                    @endif

                    <button
                        type="button"
                        onclick="toggleWishlistAjax({{ $product->id }}, this)"
                        class="px-4 py-3 rounded-xl border border-slate-200 hover:border-[#FF6B6B] text-slate-600 hover:text-[#FF6B6B] transition"
                        aria-label="Save to Wishlist"
                    >
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <div class="nova-card p-5 prose prose-sm max-w-none text-slate-600">
                <h3 class="text-base font-extrabold text-[#202334] mb-2">Product Details & Specifications</h3>
                {!! $product->description !!}
                <div class="grid grid-cols-2 gap-3 mt-4 text-xs">
                    <div class="p-3 rounded-xl bg-[#F5F6FA]"><strong>Weight:</strong> {{ $product->weight ?? '0.50' }} kg</div>
                    <div class="p-3 rounded-xl bg-[#F5F6FA]"><strong>Dimensions:</strong> {{ $product->dimensions ?? 'Standard' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Reviews --}}
    <section class="mt-14 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-4">
            <h2 class="text-2xl font-extrabold text-[#202334]">Customer Reviews ({{ $product->approvedReviews->count() }})</h2>
            @forelse($product->approvedReviews as $review)
                <div class="nova-card p-5">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-[#202334]">{{ $review->user?->name }}</span>
                            @if($review->is_verified_purchase)
                                <span class="px-2 py-0.5 rounded-full bg-[#27C99A]/15 text-[#137b5b] text-[10px] font-bold">Verified Purchase</span>
                            @endif
                        </div>
                        <span class="text-xs font-bold text-[#FFBF47]">★ {{ $review->rating }}/5</span>
                    </div>
                    @if($review->title)
                        <p class="font-bold text-sm mb-1">{{ $review->title }}</p>
                    @endif
                    <p class="text-sm text-slate-600">{{ $review->comment }}</p>
                    @if($review->admin_reply)
                        <div class="mt-3 p-3 rounded-xl bg-[#F5F6FA] text-xs text-slate-700">
                            <strong>SHOPNOVA Team:</strong> {{ $review->admin_reply }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No reviews yet. Be the first to review this product!</p>
            @endforelse
        </div>

        <div class="lg:col-span-5">
            <div class="nova-card p-6">
                <h3 class="text-lg font-extrabold text-[#202334] mb-4">Write a Review</h3>
                @auth
                    <form action="{{ route('product.reviews.store', $product) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-xs font-bold text-slate-500 block mb-1">Rating</label>
                            <select name="rating" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                                <option value="5">★★★★★ — Excellent</option>
                                <option value="4">★★★★☆ — Very Good</option>
                                <option value="3">★★★☆☆ — Good</option>
                                <option value="2">★★☆☆☆ — Fair</option>
                                <option value="1">★☆☆☆☆ — Poor</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 block mb-1">Headline</label>
                            <input type="text" name="title" placeholder="Summarize your experience" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 block mb-1">Review</label>
                            <textarea name="comment" rows="3" required placeholder="Share what you liked..." class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="nova-btn-primary w-full">Submit Review</button>
                    </form>
                @else
                    <p class="text-sm text-slate-500 mb-4">Please sign in to leave a verified product review.</p>
                    <a href="{{ route('login') }}" class="nova-btn-primary">Sign In to Review</a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Related Products --}}
    @if($related->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-2xl font-extrabold text-[#202334] mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($related as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
