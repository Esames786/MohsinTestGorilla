<?php

namespace App\Services;

use App\Models\TranslationKey;

class TranslationExportService
{
    public function export(?string $locale = null, ?array $tags = null): array
    {
        $result = [];

        $query = TranslationKey::query()->with(['values', 'tags']);

        if ($locale) {
            $query->forLocale($locale);
        }

        if ($tags && count($tags)) {
            $query->whereHas('tags', function ($q) use ($tags) {
                $q->whereIn('slug', $tags);
            });
        }

        $query->orderBy('id')->chunk(1000, function ($keys) use (&$result, $locale) {
            foreach ($keys as $key) {
                $fullKey = $this->buildFullKey($key->namespace, $key->group, $key->key);

                foreach ($key->values as $value) {
                    if ($locale && $value->locale !== $locale) {
                        continue;
                    }

                    if (! isset($result[$value->locale])) {
                        $result[$value->locale] = [];
                    }

                    $result[$value->locale][$fullKey] = $value->value;
                }
            }
        });

        return $result;
    }

    protected function buildFullKey(?string $namespace, ?string $group, string $key): string
    {
        $parts = [];

        if ($namespace !== null && $namespace !== '') {
            $parts[] = $namespace;
        }

        if ($group !== null && $group !== '') {
            $parts[] = $group;
        }

        $parts[] = $key;

        return implode('.', $parts);
    }
}
