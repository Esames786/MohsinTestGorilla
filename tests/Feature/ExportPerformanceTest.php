<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\TranslationKey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportPerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate(): string
    {
        $user = User::factory()->create([
            'email' => 'perf@example.com',
            'password' => bcrypt('secret'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'perf@example.com',
            'password' => 'secret',
        ]);

        return $response->json('token');
    }

    public function test_export_performance_on_medium_dataset(): void
    {
        $token = $this->authenticate();

        $tag = Tag::query()->create(['name' => 'Web', 'slug' => 'web']);

        $locales = ['en', 'fr', 'es', 'de'];

        $count = 2000;

        for ($i = 0; $i < $count; $i++) {
            $key = TranslationKey::query()->create([
                'namespace' => 'ns',
                'group' => 'group',
                'key' => 'key_' . $i,
                'description' => 'Description ' . $i,
            ]);

            foreach ($locales as $locale) {
                $key->values()->create([
                    'locale' => $locale,
                    'value' => $locale . ' ' . $key->key,
                ]);
            }

            $key->tags()->attach($tag->id);
        }

        $start = microtime(true);

        $response = $this->getJson('/api/v1/translations/export/all?locale=en', [
            'Authorization' => 'Bearer ' . $token,
        ]);

        $duration = microtime(true) - $start;

        $response->assertStatus(200);
        $this->assertLessThan(2.0, $duration);
    }
}
