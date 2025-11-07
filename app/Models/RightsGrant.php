<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RightsGrant extends Model
{
    protected $fillable = [
        'contract_id',
        'territory_code',
        'media_type',
        'language',
        'window_start',
        'window_end',
        'holdbacks',
        'price_tier_id',
    ];

    protected $casts = [
        'window_start' => 'date',
        'window_end' => 'date',
        'holdbacks' => 'array',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function priceTier(): BelongsTo
    {
        return $this->belongsTo(PriceTier::class);
    }
}
