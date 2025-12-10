<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function translationKeys(): BelongsToMany
    {
        return $this->belongsToMany(TranslationKey::class, 'translation_key_tag');
    }

    public function scopeWithSlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }
}
