<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{
    protected $fillable = ['type', 'title', 'url', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public static function add(string $type, string $title, ?string $url = null): void
    {
        static::create(compact('type', 'title', 'url'));
    }

    public static function markRead(string $type): void
    {
        static::where('type', $type)->whereNull('read_at')->update(['read_at' => now()]);
    }
}
