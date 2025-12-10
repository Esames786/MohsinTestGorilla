<?php

namespace Database\Factories;

use App\Models\TranslationKey;
use App\Models\TranslationValue;
use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationValueFactory extends Factory
{
    protected $model = TranslationValue::class;

    public function definition(): array
    {
        $locales = ['en', 'fr', 'es', 'de'];

        return [
            'translation_key_id' => TranslationKey::factory(),
            'locale' => $this->faker->randomElement($locales),
            'value' => $this->faker->sentence(),
        ];
    }
}
