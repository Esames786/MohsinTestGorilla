<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\TranslationKey;
use Illuminate\Database\Seeder;

class TranslationDemoSeeder extends Seeder
{
    public function run(): void
    {
        $tagNames = [
            'Mobile',
            'Desktop',
            'Web',
            'Admin',
            'Backend',
        ];

        $tags = collect($tagNames)->map(function (string $name) {
            $slug = strtolower(str_replace(' ', '-', $name));

            return Tag::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        });

        $locales = ['en', 'fr', 'es', 'de'];

        TranslationKey::factory()
            ->count(50)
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
