<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use App\Policies\AddressPolicy;
use App\Policies\OrderPolicy;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Address::class, AddressPolicy::class);

        View::composer(['layouts.storefront', 'components.*'], function ($view) {
            if (!Schema::hasTable('categories')) {
                return;
            }

            $navCategories = Cache::remember('shopnova_nav_categories', 1800, function () {
                return Category::active()
                    ->parents()
                    ->with(['activeChildren'])
                    ->orderBy('sort_order')
                    ->get();
            });

            $announcement = Setting::getValue('announcement_text', 'Free Pan-India Shipping above ₹999 • Use code NOVA10 for 10% OFF!');

            $cartCount = 0;
            $wishlistCount = 0;
            try {
                $cart = app(CartService::class)->getOrCreateCart(auth()->user());
                $cartCount = $cart->items->sum('quantity');
                if (auth()->check()) {
                    $wishlistCount = auth()->user()->wishlist?->items()->count() ?? 0;
                }
            } catch (\Throwable) {
                $cartCount = 0;
            }

            $view->with([
                'navCategories' => $navCategories,
                'announcementText' => $announcement,
                'globalCartCount' => $cartCount,
                'globalWishlistCount' => $wishlistCount,
            ]);
        });
    }
}
