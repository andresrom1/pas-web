<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CoveragePreference>
 */
class CoveragePreferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'preference' => fake()->randomElement(['all_risk', 'basic', 'third_party']),
            'metadata' => [
                'deductible' => fake()->randomElement([0, 500, 1000]),
                'limit' => fake()->randomElement([50000, 100000, 200000]),
            ],
        ];
    }
}
