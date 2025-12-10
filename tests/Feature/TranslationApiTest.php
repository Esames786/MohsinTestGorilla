<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\TranslationKey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate(): string
    {
        $user = User::factory()->create([
            'email' => 'api@example.com',
            'password' => bcrypt('secret'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'api@example.com',
            'password' => 'secret',
        ]);

        return $response->json('token');
    }

    public function test_index_returns_paginated_list(): void
    {
        $token = $this->authenticate();

        TranslationKey::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/translations?per_page=3', [
            'Authorization' => 'Bearer ' . $token,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data',
            'links',
            'meta',
        ]);
    }

    public function test_store_creates_translation_with_values_and_tags(): void
    {
        $token = $this->authenticate();

        Tag::query()->create(['name' => 'Mobile', 'slug' => 'mobile']);

        $payload = [
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
            'description' => 'Login title',
            'values' => [
                'en' => 'Login',
                'fr' => 'Connexion',
            ],
            'tags' => ['mobile'],
        ];

        $response = $this->postJson('/api/v1/translations', $payload, [
            'Authorization' => 'Bearer ' . $token,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('translation_keys', [
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
        ]);
        $this->assertDatabaseHas('translation_values', [
            'locale' => 'en',
            'value' => 'Login',
        ]);
        $this->assertDatabaseHas('translation_key_tag', [
            'translation_key_id' => $response->json('data.id'),
        ]);
    }

    public function test_update_updates_translation(): void
    {
        $token = $this->authenticate();

        Tag::query()->create(['name' => 'Mobile', 'slug' => 'mobile']);

        $key = TranslationKey::factory()->create([
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
        ]);

        $key->values()->create([
            'locale' => 'en',
            'value' => 'Old login',
        ]);

        $payload = [
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
            'description' => 'Updated',
            'values' => [
                'en' => 'New login',
            ],
            'tags' => ['mobile'],
        ];

        $response = $this->putJson('/api/v1/translations/' . $key->id, $payload, [
            'Authorization' => 'Bearer ' . $token,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('translation_keys', [
            'id' => $key->id,
            'description' => 'Updated',
        ]);
        $this->assertDatabaseHas('translation_values', [
            'translation_key_id' => $key->id,
            'locale' => 'en',
            'value' => 'New login',
        ]);
    }

    public function test_destroy_deletes_translation(): void
    {
        $token = $this->authenticate();

        $key = TranslationKey::factory()->create();

        $response = $this->deleteJson('/api/v1/translations/' . $key->id, [], [
            'Authorization' => 'Bearer ' . $token,
        ]);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('translation_keys', ['id' => $key->id]);
    }

    public function test_export_returns_expected_structure(): void
    {
        $token = $this->authenticate();

        $key = TranslationKey::factory()->create([
            'namespace' => 'auth',
            'group' => 'messages',
            'key' => 'login.title',
        ]);

        $key->values()->create([
            'locale' => 'en',
            'value' => 'Login',
        ]);

        $response = $this->getJson('/api/v1/translations/export/all?locale=en', [
            'Authorization' => 'Bearer ' . $token,
        ]);

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertArrayHasKey('en', $json);
        $this->assertArrayHasKey('auth.messages.login.title', $json['en']);
        $this->assertEquals('Login', $json['en']['auth.messages.login.title']);
    }
}
