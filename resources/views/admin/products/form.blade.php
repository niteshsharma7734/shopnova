@extends('layouts.admin')

@section('page_title', $product->exists ? 'Edit Product: '.$product->name : 'Add New Product')

@section('content')
<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($product->exists)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            <div class="nova-card p-6 space-y-4">
                <h2 class="font-extrabold">Product Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Product Name *</label>
                        <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">SKU *</label>
                        <input type="text" name="sku" required value="{{ old('sku', $product->sku) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Short Description</label>
                    <textarea name="short_description" rows="2" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">{{ old('short_description', $product->short_description) }}</textarea>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Full Description (HTML supported)</label>
                    <textarea name="description" rows="5" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="nova-card p-6 space-y-4">
                <h2 class="font-extrabold">Pricing & Stock</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Regular Price (₹) *</label>
                        <input type="number" step="0.01" name="regular_price" required value="{{ old('regular_price', $product->regular_price) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Sale Price (₹)</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Cost Price (Admin Only)</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-1">Stock Qty *</label>
                        <input type="number" name="stock_quantity" required value="{{ old('stock_quantity', $product->stock_quantity ?? 10) }}" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="nova-card p-6 space-y-4">
                <h2 class="font-extrabold">Product Images (Upload or Live URLs)</h2>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Upload Image Files (JPG, PNG, WebP)</label>
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="text-sm">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Or Paste Live Image URLs (one per line or comma-separated)</label>
                    <textarea name="image_urls" rows="3" placeholder="https://images.unsplash.com/photo-..." class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3.5 py-2.5 text-sm">{{ old('image_urls') }}</textarea>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="nova-card p-6 space-y-4">
                <h2 class="font-extrabold">Organization</h2>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Category *</label>
                    <select name="category_id" required class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2.5 text-sm">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Brand</label>
                    <select name="brand_id" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="">None</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">GST Tax Rate</label>
                    <select name="tax_rate_id" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2.5 text-sm">
                        @foreach($taxRates as $t)
                            <option value="{{ $t->id }}" @selected(old('tax_rate_id', $product->tax_rate_id) == $t->id)>{{ $t->name }} ({{ $t->rate }}%)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 block mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl bg-[#F5F6FA] border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="active" @selected(old('status', $product->status) === 'active')>Active</option>
                        <option value="draft" @selected(old('status', $product->status) === 'draft')>Draft</option>
                        <option value="archived" @selected(old('status', $product->status) === 'archived')>Archived</option>
                    </select>
                </div>
                <div class="space-y-2 pt-2 text-xs font-semibold">
                    @foreach(['is_featured' => 'Featured', 'is_trending' => 'Trending', 'is_deal' => 'Flash Deal', 'is_new_arrival' => 'New Arrival', 'is_best_seller' => 'Best Seller', 'is_recommended' => 'Recommended'] as $col => $lbl)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="{{ $col }}" value="1" @checked(old($col, $product->$col)) class="rounded text-[#6C4CF1]"> {{ $lbl }}
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="nova-btn-primary w-full py-3">{{ $product->exists ? 'Save Changes' : 'Create Product' }}</button>
            </div>
        </div>
    </div>
</form>

@if($product->exists && $product->images->isNotEmpty())
    <div class="nova-card p-6 space-y-4">
        <h2 class="font-extrabold">Product Image Manager</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($product->images as $img)
                <div class="border border-slate-200 rounded-2xl p-4 space-y-3">
                    <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-36 object-contain bg-[#F5F6FA] rounded-xl">
                    <form action="{{ route('admin.products.images.update', [$product, $img]) }}" method="POST" enctype="multipart/form-data" class="space-y-2 text-xs">
                        @csrf
                        <input type="text" name="alt_text" value="{{ $img->alt_text }}" placeholder="Alt text" class="w-full rounded-lg bg-[#F5F6FA] border border-slate-200 px-2.5 py-1.5">
                        <div class="flex items-center gap-2">
                            <input type="number" name="sort_order" value="{{ $img->sort_order }}" class="w-16 rounded-lg bg-[#F5F6FA] border border-slate-200 px-2 py-1.5">
                            <label class="flex items-center gap-1 font-bold"><input type="checkbox" name="is_primary" value="1" @checked($img->is_primary)> Primary</label>
                        </div>
                        <input type="file" name="replacement_image" accept="image/*" class="text-[11px]">
                        <div class="flex gap-2">
                            <button type="submit" class="nova-btn-dark text-xs py-1.5 px-3">Update</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.products.images.delete', [$product, $img]) }}" method="POST" onsubmit="return confirm('Delete image?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-[#FF6B6B]">Delete Image</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
