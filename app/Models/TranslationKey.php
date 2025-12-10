<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TranslationKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'namespace',
        'group',
        'key',
        'description',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(TranslationValue::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'translation_key_tag');
    }

    public function scopeForLocale($query, string $locale)
    {
        return $query->whereHas('values', function ($q) use ($locale) {
            $q->where('locale', $locale);
        });
    }

    public function scopeWithTagSlug($query, string $slug)
    {
        return $query->whereHas('tags', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    public function scopeSearchKeyOrValue($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('key', 'like', '%' . $term . '%')
                ->orWhereHas('values', function ($v) use ($term) {
                    $v->where('value', 'like', '%' . $term . '%');
                });
        });
    }
}
