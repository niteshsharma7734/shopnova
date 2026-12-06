<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'unit_price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function getCurrentUnitPriceAttribute(): string
    {
        if ($this->variant) {
            return $this->variant->effective_price;
        }

        return $this->product ? $this->product->effective_price : number_format((float) $this->unit_price, 2, '.', '');
    }

    public function getLineTotalAttribute(): string
    {
        return bcmul($this->current_unit_price, (string) $this->quantity, 2);
    }
}
