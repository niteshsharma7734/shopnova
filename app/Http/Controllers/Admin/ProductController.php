<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\TaxRate;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function index(Request $request): View
    {
        $products = Product::with(['category', 'brand', 'images'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%')->orWhere('sku', 'like', '%'.$request->q.'%'))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['status' => 'active', 'stock_status' => 'in_stock', 'low_stock_threshold' => 5]),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'taxRates' => TaxRate::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = !empty($data['slug']) ? $data['slug'] : Str::slug($data['name']).'-'.Str::lower(Str::random(4));

        $product = DB::transaction(function () use ($request, $data) {
            $product = Product::create($this->prepareProductPayload($request, $data));
            $this->handleUploads($request, $product);
            $this->syncVariants($request, $product);
            ActivityLog::record('product.created', "Created product {$product->name}", $product);

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'taxRates' => TaxRate::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);

        DB::transaction(function () use ($request, $product, $data) {
            $product->update($this->prepareProductPayload($request, $data));
            $this->handleUploads($request, $product);
            $this->syncVariants($request, $product);
            ActivityLog::record('product.updated', "Updated product {$product->name}", $product);
        });

        return back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();
        ActivityLog::record('product.deleted', "Deleted product {$name}");

        return redirect()->route('admin.products.index')->with('success', 'Product moved to trash.');
    }

    public function updateImage(Request $request, Product $product, ProductImage $image): RedirectResponse
    {
        if ((int) $image->product_id !== (int) $product->id) {
            abort(403);
        }

        $data = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_primary' => ['nullable', 'boolean'],
            'replacement_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->boolean('is_primary')) {
            $product->images()->update(['is_primary' => false]);
        }

        if ($request->hasFile('replacement_image')) {
            $this->mediaService->delete($image->path);
            $image->path = $this->mediaService->storeUploadedImage($request->file('replacement_image'), 'products');
        }

        $image->alt_text = $data['alt_text'] ?? $image->alt_text;
        $image->sort_order = $data['sort_order'] ?? $image->sort_order;
        $image->is_primary = $request->boolean('is_primary');
        $image->save();

        return back()->with('success', 'Image updated.');
    }

    public function deleteImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ((int) $image->product_id !== (int) $product->id) {
            abort(403);
        }
        $this->mediaService->delete($image->path);
        $image->delete();

        return back()->with('success', 'Image deleted.');
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'shopnova-products-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'SKU', 'Category', 'Brand', 'Regular Price', 'Sale Price', 'Stock', 'Status']);
            Product::with(['category', 'brand'])->chunk(100, function ($products) use ($handle) {
                foreach ($products as $p) {
                    fputcsv($handle, [
                        $p->id,
                        $p->name,
                        $p->sku,
                        $p->category?->name,
                        $p->brand?->name,
                        $p->regular_price,
                        $p->sale_price,
                        $p->stock_quantity,
                        $p->status,
                    ]);
                }
            });
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        if (count($rows) < 2) {
            return back()->with('error', 'CSV file is empty.');
        }

        $header = array_map('trim', array_shift($rows));
        $imported = 0;

        foreach ($rows as $row) {
            if (count($row) !== count($header)) {
                continue;
            }
            $data = array_combine($header, $row);
            $category = Category::where('name', $data['Category'] ?? '')->first() ?? Category::first();
            if (!$category || empty($data['Name']) || empty($data['SKU'])) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => $data['SKU']],
                [
                    'name' => $data['Name'],
                    'slug' => Str::slug($data['Name']).'-'.Str::lower(Str::random(4)),
                    'category_id' => $category->id,
                    'regular_price' => (float) ($data['Regular Price'] ?? 999),
                    'sale_price' => !empty($data['Sale Price']) ? (float) $data['Sale Price'] : null,
                    'stock_quantity' => (int) ($data['Stock'] ?? 10),
                    'stock_status' => ((int) ($data['Stock'] ?? 10)) > 0 ? 'in_stock' : 'out_of_stock',
                    'status' => $data['Status'] ?? 'active',
                ]
            );
            $imported++;
        }

        return back()->with('success', "Imported/updated {$imported} products via CSV.");
    }

    protected function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', 'unique:products,slug,'.($ignoreId ?? 'NULL')],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku,'.($ignoreId ?? 'NULL')],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'tax_rate_id' => ['nullable', 'exists:tax_rates,id'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,draft,archived'],
            'seo_title' => ['nullable', 'string', 'max:190'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_urls' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    protected function prepareProductPayload(Request $request, array $data): array
    {
        return [
            ...$data,
            'stock_status' => ((int) $data['stock_quantity']) > 0 ? 'in_stock' : 'out_of_stock',
            'is_featured' => $request->boolean('is_featured'),
            'is_trending' => $request->boolean('is_trending'),
            'is_deal' => $request->boolean('is_deal'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_recommended' => $request->boolean('is_recommended'),
        ];
    }

    protected function handleUploads(Request $request, Product $product): void
    {
        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $nextSort = (int) $product->images()->max('sort_order') + 1;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $idx => $file) {
                $path = $this->mediaService->storeUploadedImage($file, 'products');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt_text' => $product->name,
                    'sort_order' => $nextSort++,
                    'is_primary' => !$hasPrimary && $idx === 0,
                ]);
                $hasPrimary = true;
            }
        }

        $rawUrls = trim((string) $request->input('image_urls', ''));
        if ($rawUrls !== '') {
            $urls = preg_split('/[\r\n,]+/', $rawUrls);
            foreach ($urls as $url) {
                $url = trim($url);
                if (filter_var($url, FILTER_VALIDATE_URL) && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $url,
                        'alt_text' => $product->name,
                        'sort_order' => $nextSort++,
                        'is_primary' => !$hasPrimary,
                    ]);
                    $hasPrimary = true;
                }
            }
        }
    }

    protected function syncVariants(Request $request, Product $product): void
    {
        $variantsInput = $request->input('variants', []);
        if (!is_array($variantsInput) || empty($variantsInput)) {
            return;
        }

        $hasAny = false;
        foreach ($variantsInput as $v) {
            if (empty($v['name']) || empty($v['sku'])) {
                continue;
            }
            $hasAny = true;
            ProductVariant::updateOrCreate(
                ['sku' => $v['sku']],
                [
                    'product_id' => $product->id,
                    'name' => $v['name'],
                    'size' => $v['size'] ?? null,
                    'color' => $v['color'] ?? null,
                    'color_hex' => $v['color_hex'] ?? null,
                    'regular_price' => (float) ($v['regular_price'] ?? $product->regular_price),
                    'sale_price' => !empty($v['sale_price']) ? (float) $v['sale_price'] : null,
                    'stock_quantity' => (int) ($v['stock_quantity'] ?? 0),
                    'is_active' => true,
                ]
            );
        }

        if ($hasAny) {
            $product->has_variants = true;
            $product->syncStockStatus();
        }
    }
}
