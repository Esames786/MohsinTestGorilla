<?php

namespace Database\Factories;

use App\Models\TranslationKey;
use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationKeyFactory extends Factory
{
    protected $model = TranslationKey::class;

    public function definition(): array
    {
        $namespaces = ['auth', 'frontend', 'backend', 'dashboard', 'validation'];
        $groups = ['messages', 'labels', 'errors', 'notifications', 'general'];
        $keys = ['title', 'subtitle', 'description', 'button', 'hint'];

        $namespace = $this->faker->randomElement($namespaces);
        $group = $this->faker->randomElement($groups);
        $base = $this->faker->randomElement($keys);
        $slug = $this->faker->word();

        return [
            'namespace' => $namespace,
            'group' => $group,
            'key' => $slug . '.' . $base,
            'description' => $this->faker->sentence(),
        ];
    }
}
