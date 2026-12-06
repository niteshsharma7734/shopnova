<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function index(): View
    {
        $categories = Category::with('parent')->withCount('products')->orderBy('sort_order')->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parents = Category::parents()->orderBy('name')->get();

        return view('admin.categories.form', [
            'category' => new Category(['status' => true, 'sort_order' => 0]),
            'parents' => $parents,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        $data['slug'] = !empty($data['slug']) ? $data['slug'] : Str::slug($data['name']);
        $data['status'] = $request->boolean('status');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = $this->mediaService->storeUploadedImage($request->file('image'), 'categories');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $this->mediaService->storeUploadedImage($request->file('banner'), 'banners');
        } elseif ($request->filled('banner_url')) {
            $data['banner'] = $request->input('banner_url');
        }

        $category = Category::create($data);
        $this->clearCache();
        ActivityLog::record('category.created', "Created category {$category->name}", $category);

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category): View
    {
        $parents = Category::parents()->where('id', '!=', $category->id)->orderBy('name')->get();

        return view('admin.categories.form', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validateCategory($request, $category->id);
        $data['slug'] = !empty($data['slug']) ? $data['slug'] : Str::slug($data['name']);
        $data['status'] = $request->boolean('status');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $this->mediaService->delete($category->image);
            $data['image'] = $this->mediaService->storeUploadedImage($request->file('image'), 'categories');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        }
        if ($request->hasFile('banner')) {
            $this->mediaService->delete($category->banner);
            $data['banner'] = $this->mediaService->storeUploadedImage($request->file('banner'), 'banners');
        } elseif ($request->filled('banner_url')) {
            $data['banner'] = $request->input('banner_url');
        }

        $category->update($data);
        $this->clearCache();
        ActivityLog::record('category.updated', "Updated category {$category->name}", $category);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        $this->clearCache();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    protected function validateCategory(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:categories,slug,'.($ignoreId ?? 'NULL')],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'banner_url' => ['nullable', 'url', 'max:500'],
        ]);
    }

    protected function clearCache(): void
    {
        Cache::forget('shopnova_nav_categories');
        Cache::forget('shopnova_home_categories');
    }
}
