<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ConcernCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'requires_details',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'requires_details' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id');
    }
}