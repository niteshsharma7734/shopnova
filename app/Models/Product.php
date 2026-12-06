<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'tax_rate_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'regular_price',
        'sale_price',
        'cost_price',
        'stock_quantity',
        'low_stock_threshold',
        'stock_status',
        'weight',
        'dimensions',
        'is_featured',
        'is_trending',
        'is_deal',
        'deal_ends_at',
        'is_new_arrival',
        'is_best_seller',
        'is_recommended',
        'has_variants',
        'status',
        'views_count',
        'sales_count',
        'rating_avg',
        'rating_count',
        'seo_title',
        'seo_description',
    ];

    protected $hidden = [
        'cost_price',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'weight' => 'decimal:2',
            'rating_avg' => 'decimal:2',
            'stock_quantity' => 'integer',
            'low_stock_threshold' => 'integer',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'is_deal' => 'boolean',
            'deal_ends_at' => 'datetime',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_recommended' => 'boolean',
            'has_variants' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function taxRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved')->latest();
    }

    public function relatedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_relations', 'product_id', 'related_product_id')
            ->wherePivot('relation_type', 'related');
    }

    public function crossSellProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_relations', 'product_id', 'related_product_id')
            ->wherePivot('relation_type', 'cross_sell');
    }

    public function upsellProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_relations', 'product_id', 'related_product_id')
            ->wherePivot('relation_type', 'upsell');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_status', 'in_stock')->where('stock_quantity', '>', 0);
    }

    public function getEffectivePriceAttribute(): string
    {
        if ($this->sale_price !== null && (float) $this->sale_price > 0 && (float) $this->sale_price < (float) $this->regular_price) {
            return number_format((float) $this->sale_price, 2, '.', '');
        }

        return number_format((float) $this->regular_price, 2, '.', '');
    }

    public function getDiscountPercentageAttribute(): int
    {
        if ($this->sale_price !== null && (float) $this->sale_price > 0 && (float) $this->regular_price > 0 && (float) $this->sale_price < (float) $this->regular_price) {
            return (int) round((((float) $this->regular_price - (float) $this->sale_price) / (float) $this->regular_price) * 100);
        }

        return 0;
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();

        return \App\Services\MediaService::resolveUrl($primary?->path, 'images/placeholder-product.jpg');
    }

    public function syncStockStatus(): void
    {
        if ($this->has_variants) {
            $totalStock = (int) $this->variants()->where('is_active', true)->sum('stock_quantity');
            $this->stock_quantity = $totalStock;
        }
        $this->stock_status = $this->stock_quantity > 0 ? 'in_stock' : 'out_of_stock';
        $this->save();
    }

    public function recalculateRating(): void
    {
        $stats = $this->approvedReviews()
            ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        $this->rating_count = (int) ($stats->total ?? 0);
        $this->rating_avg = round((float) ($stats->avg_rating ?? 0), 2);
        $this->save();
    }
}
