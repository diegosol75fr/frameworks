<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $fillable = [
        'film_id',
        'platform_id',
        'status',
        'submitted_at',
        'platform_ref',
        'payload',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'payload' => 'array',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
