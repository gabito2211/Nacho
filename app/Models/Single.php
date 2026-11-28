<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Single extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'released_at', 'genre', 'cover_path', 'audio_path', 'audio_original_name', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'released_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public static function makeSlug(string $title): string
    {
        $slug = Str::slug($title);
        $base = $slug ?: 'single';
        $i = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
