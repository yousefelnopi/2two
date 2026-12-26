<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['reviewer_name', 'rating', 'comment'];

    // is_approved مش في fillable عشان الزائر ما يقدرش يوافق لنفسه
    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_approved' => 'boolean'];
    }

    public function scopeApproved(Builder $query): void
    {
        $query->where('is_approved', true);
    }
}
