<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'film_id',
        'company_id',
        'contact_id',
        'stage',
        'value_currency',
        'value_amount',
        'next_action_at',
        'notes',
    ];

    protected $casts = [
        'value_amount' => 'decimal:2',
        'next_action_at' => 'datetime',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
