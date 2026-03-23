<?php

namespace Database\Factories;

use App\Models\RiskSnapshot;
use App\Models\CoveragePreference;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Opportunity>
 */
class OpportunityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'risk_snapshot_id' => RiskSnapshot::factory(),
            'coverage_preference_id' => CoveragePreference::factory(),
            'external_quote_id' => fake()->uuid(),
            'status' => 'pending',
            'expires_at' => fake()->dateTimeBetween('+1 hour', '+24 hours'),
            'assignment_count' => 0,
        ];
    }
}
