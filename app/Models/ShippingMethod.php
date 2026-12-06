<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'rate',
        'free_shipping_threshold',
        'estimated_min_days',
        'estimated_max_days',
        'serviceable_pin_prefixes',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:2',
            'free_shipping_threshold' => 'decimal:2',
            'estimated_min_days' => 'integer',
            'estimated_max_days' => 'integer',
            'serviceable_pin_prefixes' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function isServiceableForPin(?string $pinCode): bool
    {
        $prefixes = $this->serviceable_pin_prefixes;
        if (empty($prefixes) || !$pinCode) {
            return true;
        }

        foreach ($prefixes as $prefix) {
            $prefix = trim((string) $prefix);
            if ($prefix !== '' && str_starts_with($pinCode, $prefix)) {
                return true;
            }
        }

        return false;
    }

    public function calculateShippingForSubtotal(string $subtotal): string
    {
        if ($this->free_shipping_threshold !== null && bccomp($subtotal, (string) $this->free_shipping_threshold, 2) >= 0) {
            return '0.00';
        }

        return number_format((float) $this->rate, 2, '.', '');
    }
}
