<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avail extends Model
{
    protected $fillable = [
        'film_id',
        'generated_for_platform_id',
        'territories',
        'media_types',
        'price_tier_id',
        'generated_by',
        'generated_at',
        'file_path',
    ];

    protected $casts = [
        'territories' => 'array',
        'media_types' => 'array',
        'generated_at' => 'datetime',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class, 'generated_for_platform_id');
    }

    public function priceTier(): BelongsTo
    {
        return $this->belongsTo(PriceTier::class);
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
