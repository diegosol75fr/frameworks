<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoyaltyLine extends Model
{
    protected $fillable = [
        'royalty_report_id',
        'film_id',
        'territory_code',
        'media_type',
        'currency',
        'gross_amount',
        'fees_amount',
        'net_amount',
        'transactions_count',
        'platform_ref',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'fees_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    public function royaltyReport(): BelongsTo
    {
        return $this->belongsTo(RoyaltyReport::class);
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }
}
