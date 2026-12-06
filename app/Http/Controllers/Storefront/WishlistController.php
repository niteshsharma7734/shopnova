<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index(Request $request): View
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        $items = $wishlist->items()->with(['product.images', 'product.category', 'variant'])->get();

        return view('customer.wishlist', compact('items'));
    }

    public function toggle(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
        ]);

        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        $existing = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $data['product_id'])
            ->where('product_variant_id', $data['product_variant_id'] ?? null)
            ->first();

        if ($existing) {
            $existing->delete();
            $added = false;
            $msg = 'Removed from wishlist.';
        } else {
            WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => $data['product_id'],
                'product_variant_id' => $data['product_variant_id'] ?? null,
            ]);
            $added = true;
            $msg = 'Added to wishlist!';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
                'message' => $msg,
                'wishlist_count' => $wishlist->items()->count(),
            ]);
        }

        return back()->with('success', $msg);
    }

    public function remove(Request $request, WishlistItem $item): RedirectResponse
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        if ((int) $item->wishlist_id !== (int) $wishlist->id) {
            abort(403);
        }
        $item->delete();

        return back()->with('success', 'Item removed from wishlist.');
    }

    public function moveToCart(Request $request, WishlistItem $item): RedirectResponse
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        if ((int) $item->wishlist_id !== (int) $wishlist->id) {
            abort(403);
        }

        $product = Product::findOrFail($item->product_id);
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->addItem($cart, $product, 1, $item->variant);
        $item->delete();

        return redirect()->route('cart.index')->with('success', "{$product->name} moved to your cart!");
    }
}
