<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Allocation extends Model
{
    protected $fillable = [
        'royalty_line_id',
        'rightsholder_id',
        'amount',
        'currency',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function royaltyLine(): BelongsTo
    {
        return $this->belongsTo(RoyaltyLine::class);
    }

    public function rightsholder(): BelongsTo
    {
        return $this->belongsTo(Rightsholder::class);
    }
}
