<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()->with(['images', 'category', 'brand']);

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($catSlug = $request->input('category')) {
            $category = Category::active()->where('slug', $catSlug)->first();
            if ($category) {
                $query->whereIn('category_id', $category->allDescendantIds());
            }
        }

        if ($brandSlug = $request->input('brand')) {
            $brand = Brand::active()->where('slug', $brandSlug)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        if ($request->filled('min_price')) {
            $min = (float) $request->input('min_price');
            $query->whereRaw('COALESCE(sale_price, regular_price) >= '.$min);
        }

        if ($request->filled('max_price')) {
            $max = (float) $request->input('max_price');
            $query->whereRaw('COALESCE(sale_price, regular_price) <= '.$max);
        }

        if ($request->filled('rating')) {
            $rating = (float) $request->input('rating');
            $query->whereRaw('rating_avg >= '.$rating);
        }

        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        match ($request->input('sort', 'latest')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'rating' => $query->orderByDesc('rating_avg'),
            'popular' => $query->orderByDesc('sales_count'),
            default => $query->latest(),
        };

        $products = $query->paginate(config('shopnova.pagination.shop', 12))->withQueryString();
        $categories = Category::active()->parents()->with('activeChildren')->orderBy('sort_order')->get();
        $brands = Brand::active()->orderBy('name')->get();

        $recentIds = session('recently_viewed_products', []);
        $recentlyViewed = !empty($recentIds)
            ? Product::active()->with(['images', 'category'])->whereIn('id', $recentIds)->take(4)->get()
            : collect();

        return view('storefront.shop', compact('products', 'categories', 'brands', 'recentlyViewed'));
    }

    public function autocomplete(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $products = Product::active()
            ->with('images')
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%");
            })
            ->take(6)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => '₹'.number_format((float) $p->effective_price, 2),
                'image' => $p->primary_image_url,
                'url' => route('product.show', $p->slug),
            ]);

        return response()->json($products);
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->with([
                'category.parent',
                'brand',
                'taxRate',
                'images',
                'activeVariants',
                'approvedReviews.user',
                'relatedProducts.images',
                'crossSellProducts.images',
                'upsellProducts.images',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->increment('views_count');

        $recentIds = session('recently_viewed_products', []);
        $recentIds = array_values(array_unique(array_merge([$product->id], $recentIds)));
        session(['recently_viewed_products' => array_slice($recentIds, 0, 8)]);

        $related = $product->relatedProducts->where('status', 'active');
        if ($related->isEmpty()) {
            $related = Product::active()
                ->with('images', 'category', 'brand')
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->take(4)
                ->get();
        }

        $recentlyViewed = Product::active()
            ->with('images', 'category')
            ->whereIn('id', array_diff($recentIds, [$product->id]))
            ->take(4)
            ->get();

        return view('storefront.product', compact('product', 'related', 'recentlyViewed'));
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:120'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $verifiedPurchase = OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'delivered'))
            ->exists();

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $user->id],
            [
                'rating' => $data['rating'],
                'title' => $data['title'] ?? null,
                'comment' => $data['comment'],
                'is_verified_purchase' => $verifiedPurchase,
                'status' => 'approved',
            ]
        );

        $product->recalculateRating();

        return back()->with('success', 'Thank you! Your review has been published.');
    }
}
