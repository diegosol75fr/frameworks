<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Statement extends Model
{
    protected $fillable = [
        'rightsholder_id',
        'period_start',
        'period_end',
        'total_amount',
        'currency',
        'pdf_path',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function rightsholder(): BelongsTo
    {
        return $this->belongsTo(Rightsholder::class);
    }
}
