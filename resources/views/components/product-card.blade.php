@props(['product'])

<article class="group nova-card overflow-hidden flex flex-col hover:-translate-y-1 hover:shadow-lg">
    <div class="relative aspect-square bg-[#F5F6FA] overflow-hidden">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
            <img
                src="{{ $product->primary_image_url }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            >
        </a>

        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if($product->discount_percentage > 0)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#FF6B6B] text-white shadow-xs">
                    -{{ $product->discount_percentage }}%
                </span>
            @endif
            @if($product->is_new_arrival)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#27C99A] text-[#202334]">
                    NEW
                </span>
            @endif
            @if($product->stock_quantity <= 0)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#202334] text-white">
                    OUT OF STOCK
                </span>
            @endif
        </div>

        <button
            type="button"
            onclick="toggleWishlistAjax({{ $product->id }}, this)"
            aria-label="Toggle wishlist for {{ $product->name }}"
            class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/95 shadow-sm flex items-center justify-center text-slate-400 hover:text-[#FF6B6B] transition"
        >
            <i data-lucide="heart" class="w-4 h-4"></i>
        </button>
    </div>

    <div class="p-4 flex flex-col flex-1">
        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1">
            <span class="truncate font-medium text-[#6C4CF1]">{{ $product->category?->name ?? 'SHOPNOVA' }}</span>
            @if($product->rating_count > 0)
                <span class="inline-flex items-center gap-1 font-semibold text-[#202334]">
                    <i data-lucide="star" class="w-3.5 h-3.5 text-[#FFBF47] fill-[#FFBF47]"></i>
                    {{ number_format((float) $product->rating_avg, 1) }}
                </span>
            @endif
        </div>

        <a href="{{ route('product.show', $product->slug) }}" class="font-bold text-[#202334] text-sm sm:text-base line-clamp-2 hover:text-[#6C4CF1] transition mb-2">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-2 flex items-center justify-between gap-2">
            <div>
                <span class="text-lg font-extrabold text-[#202334]">₹{{ number_format((float) $product->effective_price, 0) }}</span>
                @if($product->discount_percentage > 0)
                    <span class="text-xs text-slate-400 line-through ml-1">₹{{ number_format((float) $product->regular_price, 0) }}</span>
                @endif
            </div>

            @if($product->stock_quantity > 0)
                <button
                    type="button"
                    onclick="addToCartAjax({{ $product->id }})"
                    aria-label="Add {{ $product->name }} to cart"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#6C4CF1] px-3 py-2 text-xs font-semibold text-white hover:bg-[#5938df] transition cursor-pointer"
                >
                    <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                    <span>Add</span>
                </button>
            @else
                <a href="{{ route('product.show', $product->slug) }}" class="text-xs font-semibold text-slate-500 hover:text-[#202334]">
                    View
                </a>
            @endif
        </div>
    </div>
</article>
