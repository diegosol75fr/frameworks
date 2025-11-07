<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PriceTier extends Model
{
    protected $fillable = [
        'name',
        'description',
        'currency',
        'price_rules',
    ];

    protected $casts = [
        'price_rules' => 'array',
    ];

    public function rightsGrants(): HasMany
    {
        return $this->hasMany(RightsGrant::class);
    }

    public function avails(): HasMany
    {
        return $this->hasMany(Avail::class);
    }
}
