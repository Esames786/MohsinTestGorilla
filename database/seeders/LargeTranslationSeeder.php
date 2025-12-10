<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\TranslationKey;
use Illuminate\Database\Seeder;

class LargeTranslationSeeder extends Seeder
{
    public function run(): void
    {
        $tagNames = [
            'Mobile',
            'Desktop',
            'Web',
            'Admin',
            'Backend',
            'Public',
            'Internal',
        ];

        $tags = collect($tagNames)->map(function (string $name) {
            $slug = strtolower(str_replace(' ', '-', $name));

            return Tag::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        });

        $locales = ['en', 'fr', 'es', 'de'];
        $totalKeys = 25000;
        $batchSize = 500;

        for ($offset = 0; $offset < $totalKeys; $offset += $batchSize) {
            $count = min($batchSize, $totalKeys - $offset);

            TranslationKey::factory()
                ->count($count)
                ->create()
                ->each(function (TranslationKey $key) use ($tags, $locales) {
                    foreach ($locales as $locale) {
                        $key->values()->create([
                            'locale' => $locale,
                            'value' => $locale . ' ' . $key->key . ' ' . $key->namespace,
                        ]);
                    }

                    $attach = $tags->random(rand(1, 3))->pluck('id')->all();
                    $key->tags()->sync($attach);
                });
        }
    }
}
