<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FilmVersion extends Model
{
    protected $fillable = [
        'film_id',
        'name',
        'cut_length',
        'aspect_ratio',
        'resolution',
        'audio_formats',
        'subtitles',
        'delivery_spec',
    ];

    protected $casts = [
        'audio_formats' => 'array',
        'subtitles' => 'array',
        'delivery_spec' => 'array',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }
}
