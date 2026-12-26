<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Governorate extends Model
{
protected $fillable = ['name', 'shipping_fee', 'is_active'];

protected function casts(): array
{
    return ['shipping_fee' => 'decimal:2', 'is_active' => 'boolean'];
}


    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
