<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'type',
        'billing_info',
        'vat_number',
        'country',
        'website',
        'notes',
    ];

    protected $casts = [
        'billing_info' => 'array',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'counterparty_company_id');
    }

    public function rightsholders(): HasMany
    {
        return $this->hasMany(Rightsholder::class);
    }
}
