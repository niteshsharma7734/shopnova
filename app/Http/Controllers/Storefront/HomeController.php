<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroBanners = Banner::activeLocation('hero')->get();
        $promoBanner = Banner::activeLocation('promo')->first();
        $instagramBanners = Banner::activeLocation('instagram')->take(6)->get();

        $shopCategories = Cache::remember('shopnova_home_categories', 600, function () {
            return Category::active()->parents()->withCount('products')->orderBy('sort_order')->take(6)->get();
        });

        $brands = Brand::active()->where('is_featured', true)->take(8)->get();

        $trendingProducts = Product::active()->with(['images', 'category', 'brand'])->where('is_trending', true)->take(8)->get();
        $dealProducts = Product::active()->with(['images', 'category', 'brand'])->where('is_deal', true)->take(4)->get();
        $featuredProducts = Product::active()->with(['images', 'category', 'brand'])->where('is_featured', true)->take(8)->get();
        $bestSellers = Product::active()->with(['images', 'category', 'brand'])->where('is_best_seller', true)->take(4)->get();
        $newArrivals = Product::active()->with(['images', 'category', 'brand'])->where('is_new_arrival', true)->latest()->take(4)->get();
        $recommendedProducts = Product::active()->with(['images', 'category', 'brand'])->where('is_recommended', true)->take(4)->get();

        $customerReviews = Review::approved()->with(['user', 'product'])->latest()->take(6)->get();
        $flashDealEndsAt = $dealProducts->whereNotNull('deal_ends_at')->min('deal_ends_at') ?? now()->addDays(2);

        return view('storefront.home', compact(
            'heroBanners',
            'promoBanner',
            'instagramBanners',
            'shopCategories',
            'brands',
            'trendingProducts',
            'dealProducts',
            'featuredProducts',
            'bestSellers',
            'newArrivals',
            'recommendedProducts',
            'customerReviews',
            'flashDealEndsAt'
        ));
    }

    public function categories(): View
    {
        $categories = Category::active()
            ->parents()
            ->with(['activeChildren' => fn ($q) => $q->withCount('products')])
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return view('storefront.categories', compact('categories'));
    }

    public function category(Request $request, string $slug): View
    {
        $category = Category::active()->where('slug', $slug)->with(['parent', 'activeChildren'])->firstOrFail();
        $categoryIds = $category->allDescendantIds();

        $products = Product::active()
            ->with(['images', 'brand', 'category'])
            ->whereIn('category_id', $categoryIds)
            ->when($request->filled('sort'), function ($q) use ($request) {
                match ($request->input('sort')) {
                    'price_asc' => $q->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
                    'price_desc' => $q->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
                    'rating' => $q->orderByDesc('rating_avg'),
                    default => $q->latest(),
                };
            }, fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        return view('storefront.category', compact('category', 'products'));
    }

    public function brand(Request $request, string $slug): View
    {
        $brand = Brand::active()->where('slug', $slug)->firstOrFail();
        $products = Product::active()
            ->with(['images', 'category', 'brand'])
            ->where('brand_id', $brand->id)
            ->latest()
            ->paginate(12);

        return view('storefront.brand', compact('brand', 'products'));
    }

    public function deals(): View
    {
        $products = Product::active()->with(['images', 'category', 'brand'])->where('is_deal', true)->paginate(12);

        return view('storefront.collection', [
            'title' => "Today's Flash Deals",
            'subtitle' => 'Limited-time price drops across top categories — grab them before stock runs out.',
            'badge' => 'FLASH DEALS',
            'products' => $products,
        ]);
    }

    public function newArrivals(): View
    {
        $products = Product::active()->with(['images', 'category', 'brand'])->where('is_new_arrival', true)->latest()->paginate(12);

        return view('storefront.collection', [
            'title' => 'New Arrivals',
            'subtitle' => 'Fresh drops and newly launched essentials curated for this season.',
            'badge' => 'JUST LANDED',
            'products' => $products,
        ]);
    }

    public function bestSellers(): View
    {
        $products = Product::active()->with(['images', 'category', 'brand'])->where('is_best_seller', true)->orderByDesc('sales_count')->paginate(12);

        return view('storefront.collection', [
            'title' => 'Best Sellers',
            'subtitle' => 'Most-loved products rated highest by SHOPNOVA shoppers across India.',
            'badge' => 'TOP RATED',
            'products' => $products,
        ]);
    }

    public function about(): View
    {
        $page = Page::where('slug', 'about')->first();

        return view('storefront.about', compact('page'));
    }

    public function contact(): View
    {
        return view('storefront.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Thank you for reaching out! Our support team will reply within 24 hours.');
    }

    public function faq(): View
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category');

        return view('storefront.faq', compact('faqs'));
    }

    public function blog(): View
    {
        $blogs = Blog::published()->with(['category', 'author'])->paginate(9);

        return view('storefront.blog', compact('blogs'));
    }

    public function blogShow(string $slug): View
    {
        $blog = Blog::published()->where('slug', $slug)->with(['category', 'author'])->firstOrFail();
        $blog->increment('views_count');
        $relatedBlogs = Blog::published()->where('id', '!=', $blog->id)->take(3)->get();

        return view('storefront.blog-show', compact('blog', 'relatedBlogs'));
    }

    public function page(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('storefront.page', compact('page'));
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            ['name' => $validated['name'] ?? null, 'status' => 'subscribed', 'subscribed_at' => now()]
        );

        return back()->with('success', 'Subscribed! Welcome to SHOPNOVA insider updates.');
    }

    public function sitemap(): Response
    {
        $products = Product::active()->select('slug', 'updated_at')->get();
        $categories = Category::active()->select('slug', 'updated_at')->get();
        $blogs = Blog::published()->select('slug', 'updated_at')->get();

        return response()
            ->view('storefront.sitemap', compact('products', 'categories', 'blogs'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /checkout\nDisallow: /account\nSitemap: ".url('/sitemap.xml')."\n";

        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
