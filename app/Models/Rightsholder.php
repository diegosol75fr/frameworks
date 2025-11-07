<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rightsholder extends Model
{
    protected $fillable = [
        'company_id',
        'contact_id',
        'display_name',
        'payment_details',
    ];

    protected $casts = [
        'payment_details' => 'array',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function films(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'film_rightsholder')
            ->withPivot('share_percent')
            ->withTimestamps();
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function statements(): HasMany
    {
        return $this->hasMany(Statement::class);
    }
}
