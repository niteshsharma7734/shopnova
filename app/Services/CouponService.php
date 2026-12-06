<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function validateAndCalculate(string $code, Cart $cart, ?User $user = null): array
    {
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();

        if (!$coupon || !$coupon->is_active) {
            throw ValidationException::withMessages(['coupon_code' => 'Invalid or inactive coupon code.']);
        }

        $now = now();
        if ($coupon->starts_at && $coupon->starts_at->gt($now)) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon is not active yet.']);
        }
        if ($coupon->expires_at && $coupon->expires_at->lt($now)) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon has expired.']);
        }
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon has reached its global usage limit.']);
        }
        if ($user && $coupon->per_customer_limit !== null) {
            $userUsages = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', $user->id)
                ->count();
            if ($userUsages >= $coupon->per_customer_limit) {
                throw ValidationException::withMessages(['coupon_code' => 'You have already reached the usage limit for this coupon.']);
            }
        }

        $eligibleSubtotal = $this->computeEligibleSubtotal($coupon, $cart);
        if (bccomp($eligibleSubtotal, '0.00', 2) <= 0) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon is not applicable to the items in your cart.']);
        }

        if (bccomp($eligibleSubtotal, (string) $coupon->min_cart_value, 2) < 0) {
            throw ValidationException::withMessages([
                'coupon_code' => 'Minimum eligible cart value of ₹'.number_format((float) $coupon->min_cart_value, 2).' is required.',
            ]);
        }

        $discount = '0.00';
        if ($coupon->type === 'percentage') {
            $raw = bcdiv(bcmul($eligibleSubtotal, (string) $coupon->value, 4), '100', 2);
            $discount = $raw;
            if ($coupon->max_discount !== null && bccomp($discount, (string) $coupon->max_discount, 2) > 0) {
                $discount = number_format((float) $coupon->max_discount, 2, '.', '');
            }
        } else {
            $discount = number_format((float) $coupon->value, 2, '.', '');
        }

        if (bccomp($discount, $eligibleSubtotal, 2) > 0) {
            $discount = $eligibleSubtotal;
        }

        return [
            'coupon' => $coupon,
            'discount' => $discount,
        ];
    }

    protected function computeEligibleSubtotal(Coupon $coupon, Cart $cart): string
    {
        $cart->loadMissing('items.product.category', 'items.variant');
        $allowedCategories = $coupon->category_ids ?: [];
        $allowedProducts = $coupon->product_ids ?: [];

        $subtotal = '0.00';
        foreach ($cart->items as $item) {
            $product = $item->product;
            if (!$product) {
                continue;
            }
            if (!empty($allowedProducts) && !in_array($product->id, $allowedProducts)) {
                continue;
            }
            if (!empty($allowedCategories) && !in_array($product->category_id, $allowedCategories)) {
                continue;
            }
            $subtotal = bcadd($subtotal, $item->line_total, 2);
        }

        return $subtotal;
    }
}
