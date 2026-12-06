<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index(Request $request): View
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $totals = $this->cartService->calculateTotals($cart, null, 'razorpay', $request->user());

        return view('storefront.cart', compact('cart', 'totals'));
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $variant = !empty($data['product_variant_id'])
            ? ProductVariant::where('product_id', $product->id)->findOrFail($data['product_variant_id'])
            : null;

        try {
            $cart = $this->cartService->getOrCreateCart($request->user());
            $this->cartService->addItem($cart, $product, (int) ($data['quantity'] ?? 1), $variant);
            $cart->refresh();
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => collect($e->errors())->flatten()->first()], 422);
            }

            return back()->withErrors($e->errors());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$product->name} added to cart.",
                'cart_count' => $cart->items()->sum('quantity'),
            ]);
        }

        return back()->with('success', "{$product->name} added to your cart!");
    }

    public function update(Request $request, CartItem $item): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = $this->cartService->getOrCreateCart($request->user());

        try {
            $this->cartService->updateItemQuantity($cart, $item, (int) $data['quantity']);
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => collect($e->errors())->flatten()->first()], 422);
            }

            return back()->withErrors($e->errors());
        }

        if ($request->expectsJson()) {
            $cart->refresh();
            $totals = $this->cartService->calculateTotals($cart, null, 'razorpay', $request->user());

            return response()->json([
                'message' => 'Cart updated.',
                'cart_count' => $cart->items()->sum('quantity'),
                'totals' => $totals,
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $item): RedirectResponse|JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->removeItem($cart, $item);

        if ($request->expectsJson()) {
            $cart->refresh();

            return response()->json([
                'message' => 'Item removed.',
                'cart_count' => $cart->items()->sum('quantity'),
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
        ]);

        $cart = $this->cartService->getOrCreateCart($request->user());
        $result = $this->cartService->applyCoupon($cart, $data['coupon_code'], $request->user());

        return back()->with('success', "Coupon {$result['coupon']->code} applied! You saved ₹".number_format((float) $result['discount'], 2).'.');
    }

    public function removeCoupon(Request $request): RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->removeCoupon($cart);

        return back()->with('success', 'Coupon removed.');
    }
}
