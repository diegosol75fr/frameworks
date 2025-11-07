<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoyaltyReport extends Model
{
    protected $fillable = [
        'platform_id',
        'period_start',
        'period_end',
        'file_path',
        'status',
        'notes',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
    ];

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function royaltyLines(): HasMany
    {
        return $this->hasMany(RoyaltyLine::class);
    }
}
