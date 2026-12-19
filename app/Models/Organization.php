<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'logo_url',
    ];

    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class);
    }
}