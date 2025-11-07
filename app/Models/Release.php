<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Release extends Model
{
    protected $fillable = [
        'release_calendar_id',
        'film_id',
        'platform_id',
        'release_date',
        'country',
        'notes',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    public function releaseCalendar(): BelongsTo
    {
        return $this->belongsTo(ReleaseCalendar::class);
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
