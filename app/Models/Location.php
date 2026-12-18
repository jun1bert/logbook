<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'allow_computer_usage',
        'allow_uconnect',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'allow_computer_usage' => 'boolean',
            'allow_uconnect' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}