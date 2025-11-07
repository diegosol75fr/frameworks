<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReleaseCalendar extends Model
{
    protected $fillable = [
        'name',
        'scope',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    public function releases(): HasMany
    {
        return $this->hasMany(Release::class);
    }
}
