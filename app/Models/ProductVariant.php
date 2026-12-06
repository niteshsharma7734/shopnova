<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'size',
        'color',
        'color_hex',
        'regular_price',
        'sale_price',
        'cost_price',
        'stock_quantity',
        'image',
        'is_active',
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
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttributeValue::class, 'product_variant_attribute_values');
    }

    public function getEffectivePriceAttribute(): string
    {
        if ($this->sale_price !== null && (float) $this->sale_price > 0 && (float) $this->sale_price < (float) $this->regular_price) {
            return number_format((float) $this->sale_price, 2, '.', '');
        }

        return number_format((float) $this->regular_price, 2, '.', '');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return \App\Services\MediaService::resolveUrl($this->image, 'images/placeholder-product.jpg');
        }

        return $this->product ? $this->product->primary_image_url : asset('images/placeholder-product.jpg');
    }
}
