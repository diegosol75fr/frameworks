<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Film extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'original_title',
        'synopsis',
        'year',
        'runtime_minutes',
        'country',
        'languages',
        'genres',
        'imdb_id',
        'tmdb_id',
        'status',
        'rating_cert',
        'trailer_url',
        'created_by',
        'updated_by',
        'published_at',
    ];

    protected $casts = [
        'languages' => 'array',
        'genres' => 'array',
        'published_at' => 'datetime',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(FilmVersion::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'film_person')
            ->withPivot('role', 'credit_order')
            ->withTimestamps();
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function rightsholders(): BelongsToMany
    {
        return $this->belongsToMany(Rightsholder::class, 'film_rightsholder')
            ->withPivot('share_percent')
            ->withTimestamps();
    }

    public function releases(): HasMany
    {
        return $this->hasMany(Release::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function avails(): HasMany
    {
        return $this->hasMany(Avail::class);
    }

    public function deliveryOrders(): HasMany
    {
        return $this->hasMany(DeliveryOrder::class);
    }

    public function royaltyLines(): HasMany
    {
        return $this->hasMany(RoyaltyLine::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('poster')->singleFile();
    }
}
