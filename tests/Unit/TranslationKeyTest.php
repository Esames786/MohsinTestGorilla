<?php

namespace Tests\Unit;

use App\Models\Tag;
use App\Models\TranslationKey;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationKeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_for_locale_scope_filters_by_locale(): void
    {
        $key1 = TranslationKey::factory()->create();
        $key1->values()->create([
            'locale' => 'en',
            'value' => 'English value',
        ]);

        $key2 = TranslationKey::factory()->create();
        $key2->values()->create([
            'locale' => 'fr',
            'value' => 'French value',
        ]);

        $results = TranslationKey::query()->forLocale('en')->get();

        $this->assertTrue($results->contains($key1));
        $this->assertFalse($results->contains($key2));
    }

    public function test_with_tag_slug_scope_filters_by_tag(): void
    {
        $tagA = Tag::query()->create(['name' => 'Mobile', 'slug' => 'mobile']);
        $tagB = Tag::query()->create(['name' => 'Desktop', 'slug' => 'desktop']);

        $key1 = TranslationKey::factory()->create();
        $key1->tags()->attach($tagA);

        $key2 = TranslationKey::factory()->create();
        $key2->tags()->attach($tagB);

        $results = TranslationKey::query()->withTagSlug('mobile')->get();

        $this->assertTrue($results->contains($key1));
        $this->assertFalse($results->contains($key2));
    }

    public function test_search_key_or_value_scope_searches_in_key_and_values(): void
    {
        $key1 = TranslationKey::factory()->create(['key' => 'auth.login.title']);
        $key1->values()->create([
            'locale' => 'en',
            'value' => 'Login to your account',
        ]);

        $key2 = TranslationKey::factory()->create(['key' => 'dashboard.home']);
        $key2->values()->create([
            'locale' => 'en',
            'value' => 'Welcome home',
        ]);

        $resultsKey = TranslationKey::query()->searchKeyOrValue('auth.login')->get();
        $resultsValue = TranslationKey::query()->searchKeyOrValue('Welcome')->get();

        $this->assertTrue($resultsKey->contains($key1));
        $this->assertFalse($resultsKey->contains($key2));

        $this->assertTrue($resultsValue->contains($key2));
        $this->assertFalse($resultsValue->contains($key1));
    }
}
