<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Platform extends Model
{
    protected $fillable = [
        'name',
        'code',
        'region_support',
        'ingestion_format',
        'status',
    ];

    protected $casts = [
        'region_support' => 'array',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function royaltyReports(): HasMany
    {
        return $this->hasMany(RoyaltyReport::class);
    }

    public function releases(): HasMany
    {
        return $this->hasMany(Release::class);
    }

    public function deliveryOrders(): HasMany
    {
        return $this->hasMany(DeliveryOrder::class);
    }

    public function avails(): HasMany
    {
        return $this->hasMany(Avail::class, 'generated_for_platform_id');
    }
}
