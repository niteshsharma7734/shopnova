<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Review;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function banners(): View
    {
        $banners = Banner::orderBy('location')->orderBy('sort_order')->paginate(15);

        return view('admin.content.banners', compact('banners'));
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:60'],
            'button_text' => ['nullable', 'string', 'max:60'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'location' => ['required', 'in:hero,promo,sidebar,instagram'],
            'bg_color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required_without:image_url', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['required_without:image', 'nullable', 'url', 'max:500'],
        ]);

        $data['image'] = $request->hasFile('image')
            ? $this->mediaService->storeUploadedImage($request->file('image'), 'banners')
            : $request->input('image_url');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Banner::create($data);

        return back()->with('success', 'Banner created.');
    }

    public function toggleBanner(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => !$banner->is_active]);

        return back()->with('success', 'Banner status updated.');
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        $this->mediaService->delete($banner->image);
        $banner->delete();

        return back()->with('success', 'Banner deleted.');
    }

    public function reviews(): View
    {
        $reviews = Review::with(['product', 'user'])->latest()->paginate(15);

        return view('admin.content.reviews', compact('reviews'));
    }

    public function updateReview(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'admin_reply' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update($data);
        $review->product?->recalculateRating();

        return back()->with('success', 'Review updated.');
    }

    public function blogs(): View
    {
        $blogs = Blog::with(['category', 'author'])->latest()->paginate(12);
        $categories = BlogCategory::all();

        return view('admin.content.blogs', compact('blogs', 'categories'));
    }

    public function storeBlog(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'featured_image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(4));
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->mediaService->storeUploadedImage($request->file('featured_image'), 'blogs');
        } elseif ($request->filled('featured_image_url')) {
            $data['featured_image'] = $request->input('featured_image_url');
        }

        Blog::create($data);

        return back()->with('success', 'Blog post saved.');
    }

    public function destroyBlog(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return back()->with('success', 'Blog post deleted.');
    }

    public function pages(): View
    {
        $pages = Page::orderBy('title')->get();

        return view('admin.content.pages', compact('pages'));
    }

    public function updatePage(Request $request, Page $page): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'content' => ['required', 'string'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $page->update([
            ...$data,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "CMS page '{$page->title}' updated.");
    }

    public function messages(): View
    {
        $messages = ContactMessage::latest()->paginate(15);

        return view('admin.content.messages', compact('messages'));
    }

    public function updateMessage(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved'],
            'admin_reply' => ['nullable', 'string', 'max:2000'],
        ]);

        $message->update([
            ...$data,
            'replied_at' => !empty($data['admin_reply']) ? now() : $message->replied_at,
        ]);

        return back()->with('success', 'Message updated.');
    }

    public function subscribers(): View
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(25);

        return view('admin.content.subscribers', compact('subscribers'));
    }

    public function exportSubscribers(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Name', 'Status', 'Subscribed At']);
            NewsletterSubscriber::chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $r) {
                    fputcsv($handle, [$r->email, $r->name, $r->status, $r->subscribed_at]);
                }
            });
            fclose($handle);
        }, 'shopnova-subscribers.csv', ['Content-Type' => 'text/csv']);
    }
}
