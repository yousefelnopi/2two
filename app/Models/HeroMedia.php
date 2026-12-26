<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroMedia extends Model
{
    protected $fillable = ['video_path', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
