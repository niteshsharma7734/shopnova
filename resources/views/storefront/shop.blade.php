@extends('layouts.storefront')

@section('title', 'Shop All Products — SHOPNOVA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ viewMode: 'grid' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#202334]">Explore All Products</h1>
            <p class="text-sm text-slate-500">Showing {{ $products->total() }} curated products</p>
        </div>

        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('shop') }}" class="flex items-center gap-2">
                @foreach(request()->except(['sort', 'page']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <select name="sort" onchange="this.form.submit()" class="rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm font-semibold">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest First</option>
                    <option value="popular" @selected(request('sort') === 'popular')>Most Popular</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                    <option value="rating" @selected(request('sort') === 'rating')>Highest Rated</option>
                </select>
            </form>

            <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1">
                <button type="button" @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-[#6C4CF1] text-white' : 'text-slate-500'" class="p-2 rounded-lg transition" aria-label="Grid view">
                    <i data-lucide="grid-2x2" class="w-4 h-4"></i>
                </button>
                <button type="button" @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-[#6C4CF1] text-white' : 'text-slate-500'" class="p-2 rounded-lg transition" aria-label="List view">
                    <i data-lucide="list" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Filters Sidebar --}}
        <aside class="lg:col-span-3">
            <form method="GET" action="{{ route('shop') }}" class="nova-card p-5 space-y-5 sticky top-28">
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Keyword or SKU..." class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Category</label>
                    <select name="category" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                            @foreach($cat->activeChildren as $child)
                                <option value="{{ $child->slug }}" @selected(request('category') === $child->slug)>— {{ $child->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Brand</label>
                    <select name="brand" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected(request('brand') === $brand->slug)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Price Range (₹)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Minimum Rating</label>
                    <select name="rating" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                        <option value="">Any Rating</option>
                        <option value="4" @selected(request('rating') == '4')>4★ & Above</option>
                        <option value="3" @selected(request('rating') == '3')>3★ & Above</option>
                    </select>
                </div>

                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded text-[#6C4CF1]">
                    <span>In Stock Only</span>
                </label>

                <div class="flex gap-2">
                    <button type="submit" class="nova-btn-primary flex-1">Apply</button>
                    <a href="{{ route('shop') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-sm font-semibold hover:bg-slate-200">Reset</a>
                </div>
            </form>
        </aside>

        {{-- Product Listing --}}
        <div class="lg:col-span-9 space-y-6">
            @if($products->isEmpty())
                <x-empty-state title="No matching products found" message="Try clearing a filter or searching for another keyword." />
            @else
                <div x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div x-show="viewMode === 'list'" x-cloak class="space-y-4">
                    @foreach($products as $product)
                        <div class="nova-card p-4 flex flex-col sm:flex-row gap-4 items-center">
                            <a href="{{ route('product.show', $product->slug) }}" class="w-32 h-32 rounded-xl overflow-hidden bg-[#F5F6FA] shrink-0">
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </a>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-[#6C4CF1]">{{ $product->category?->name }} • {{ $product->brand?->name }}</p>
                                <a href="{{ route('product.show', $product->slug) }}" class="text-lg font-extrabold text-[#202334] hover:text-[#6C4CF1]">{{ $product->name }}</a>
                                <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $product->short_description }}</p>
                            </div>
                            <div class="text-right shrink-0 space-y-2">
                                <p class="text-xl font-extrabold text-[#202334]">₹{{ number_format((float) $product->effective_price, 0) }}</p>
                                <button type="button" onclick="addToCartAjax({{ $product->id }})" class="nova-btn-primary">Add to Cart</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>{{ $products->links() }}</div>
            @endif

            @if($recentlyViewed->isNotEmpty())
                <div class="pt-8 border-t border-slate-200">
                    <h2 class="text-xl font-extrabold text-[#202334] mb-4">Recently Viewed</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach($recentlyViewed as $recent)
                            <x-product-card :product="$recent" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
