<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\DB;

class TranslationService
{
    public function create(array $data): TranslationKey
    {
        return DB::transaction(function () use ($data) {
            $key = TranslationKey::query()->create([
                'namespace' => $data['namespace'] ?? null,
                'group' => $data['group'] ?? null,
                'key' => $data['key'],
                'description' => $data['description'] ?? null,
            ]);

            $this->syncValues($key, $data['values'] ?? []);
            $this->syncTags($key, $data['tags'] ?? []);

            return $key->load(['values', 'tags']);
        });
    }

    public function update(TranslationKey $key, array $data): TranslationKey
    {
        return DB::transaction(function () use ($key, $data) {
            $key->update([
                'namespace' => $data['namespace'] ?? null,
                'group' => $data['group'] ?? null,
                'key' => $data['key'],
                'description' => $data['description'] ?? null,
            ]);

            if (array_key_exists('values', $data)) {
                $this->syncValues($key, $data['values']);
            }

            if (array_key_exists('tags', $data)) {
                $this->syncTags($key, $data['tags']);
            }

            return $key->load(['values', 'tags']);
        });
    }

    public function delete(TranslationKey $key): void
    {
        DB::transaction(function () use ($key) {
            $key->tags()->detach();
            $key->values()->delete();
            $key->delete();
        });
    }

    protected function syncValues(TranslationKey $key, array $values): void
    {
        $existing = $key->values()->get()->keyBy('locale');

        foreach ($values as $locale => $value) {
            $record = $existing->get($locale);

            if ($record) {
                $record->update([
                    'value' => $value,
                ]);
            } else {
                $key->values()->create([
                    'locale' => $locale,
                    'value' => $value,
                ]);
            }
        }

        $localesToKeep = array_keys($values);

        if (count($localesToKeep)) {
            $key->values()
                ->whereNotIn('locale', $localesToKeep)
                ->delete();
        } else {
            $key->values()->delete();
        }
    }

    protected function syncTags(TranslationKey $key, array $tagSlugs): void
    {
        if (! count($tagSlugs)) {
            $key->tags()->detach();

            return;
        }

        $tags = Tag::query()
            ->whereIn('slug', $tagSlugs)
            ->pluck('id')
            ->all();

        $key->tags()->sync($tags);
    }
}
