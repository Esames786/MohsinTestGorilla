<?php

namespace Tests\Unit;

use App\Models\Tag;
use App\Models\TranslationKey;
use App\Services\TranslationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TranslationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = $this->app->make(TranslationService::class);
    }

    public function test_create_creates_key_values_and_tags(): void
    {
        Tag::query()->create(['name' => 'Mobile', 'slug' => 'mobile']);
        Tag::query()->create(['name' => 'Desktop', 'slug' => 'desktop']);

        $data = [
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
            'description' => 'Login title',
            'values' => [
                'en' => 'Login',
                'fr' => 'Connexion',
            ],
            'tags' => ['mobile', 'desktop'],
        ];

        $key = $this->service->create($data);

        $this->assertDatabaseHas('translation_keys', [
            'id' => $key->id,
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
        ]);

        $this->assertCount(2, $key->values);
        $this->assertEquals('Login', $key->values->firstWhere('locale', 'en')->value);
        $this->assertEquals('Connexion', $key->values->firstWhere('locale', 'fr')->value);
        $this->assertCount(2, $key->tags);
    }

    public function test_update_updates_values_and_tags(): void
    {
        $tagMobile = Tag::query()->create(['name' => 'Mobile', 'slug' => 'mobile']);
        $tagDesktop = Tag::query()->create(['name' => 'Desktop', 'slug' => 'desktop']);
        $tagWeb = Tag::query()->create(['name' => 'Web', 'slug' => 'web']);

        $key = TranslationKey::query()->create([
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
            'description' => 'Old description',
        ]);

        $key->values()->create([
            'locale' => 'en',
            'value' => 'Old login',
        ]);

        $key->tags()->attach([$tagMobile->id, $tagDesktop->id]);

        $data = [
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
            'description' => 'New description',
            'values' => [
                'en' => 'New login',
                'fr' => 'Nouveau login',
            ],
            'tags' => ['web'],
        ];

        $updated = $this->service->update($key, $data);

        $this->assertEquals('New description', $updated->description);
        $this->assertEquals('New login', $updated->values->firstWhere('locale', 'en')->value);
        $this->assertEquals('Nouveau login', $updated->values->firstWhere('locale', 'fr')->value);
        $this->assertCount(1, $updated->tags);
        $this->assertTrue($updated->tags->contains('id', $tagWeb->id));
    }

    public function test_delete_removes_key_values_and_relations(): void
    {
        $tag = Tag::query()->create(['name' => 'Mobile', 'slug' => 'mobile']);

        $key = TranslationKey::query()->create([
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
            'description' => 'Description',
        ]);

        $key->values()->create([
            'locale' => 'en',
            'value' => 'Login',
        ]);

        $key->tags()->attach($tag->id);

        $this->service->delete($key);

        $this->assertDatabaseMissing('translation_keys', ['id' => $key->id]);
        $this->assertDatabaseMissing('translation_values', ['translation_key_id' => $key->id]);
        $this->assertDatabaseMissing('translation_key_tag', ['translation_key_id' => $key->id]);
    }
}
