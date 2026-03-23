<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RiskSnapshot>
 */
class RiskSnapshotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'marca' => fake()->word(),
            'modelo' => fake()->word(),
            'version' => fake()->word(),
            'year' => fake()->numberBetween(2010, 2025),
            'combustible' => fake()->randomElement(['gasolina', 'diesel', 'hibrido', 'electrico']),
            'uso' => fake()->randomElement(['particular', 'comercial', 'taxi', 'remis']),
            'codigo_postal' => fake()->postcode(),
            'dni' => fake()->numerify('########'),
            'edad_conductor' => fake()->dateTimeBetween('-60 years', '-18 years'),
        ];
    }}