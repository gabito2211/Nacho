<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArtistProfile extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'alias', 'description', 'about_me', 'avatar_path', 'cover_path',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order')->orderByDesc('id');
    }

    public function displayName(): string
    {
        return $this->alias ?: trim($this->first_name . ' ' . $this->last_name);
    }
}
