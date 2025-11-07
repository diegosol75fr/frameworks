<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Person extends Model
{
    protected $fillable = [
        'name',
        'role_tags',
        'external_ids',
    ];

    protected $casts = [
        'role_tags' => 'array',
        'external_ids' => 'array',
    ];

    public function films(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'film_person')
            ->withPivot('role', 'credit_order')
            ->withTimestamps();
    }
}
