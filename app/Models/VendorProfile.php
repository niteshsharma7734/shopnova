<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProfile extends Model
{
    protected $fillable = [
        'vendor_id', 'business_email', 'business_phone', 'gstin', 'pan',
        'description', 'logo', 'banner', 'address', 'city', 'state', 'pin_code', 'bank_details',
    ];

    protected function casts(): array
    {
        return ['bank_details' => 'array'];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
