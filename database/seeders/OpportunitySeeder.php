<?php

namespace Database\Seeders;

use App\Models\CoveragePreference;
use App\Models\Opportunity;
use App\Models\OpportunityAssignment;
use App\Models\Pas;
use App\Models\RiskSnapshot;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample vehicles
        $vehicles = [
            ['marca' => 'Toyota', 'modelo' => 'Corolla', 'version' => '1.6 GX', 'year' => 2022, 'combustible' => 'gasolina'],
            ['marca' => 'Ford', 'modelo' => 'Focus', 'version' => '2.0 SE', 'year' => 2021, 'combustible' => 'gasolina'],
            ['marca' => 'Volkswagen', 'modelo' => 'Gol', 'version' => 'Hatchback', 'year' => 2023, 'combustible' => 'gasolina'],
            ['marca' => 'Chevrolet', 'modelo' => 'Cruze', 'version' => 'LTZ', 'year' => 2020, 'combustible' => 'diesel'],
            ['marca' => 'Honda', 'modelo' => 'Civic', 'version' => '2.0 EX', 'year' => 2024, 'combustible' => 'gasolina'],
            ['marca' => 'Fiat', 'modelo' => 'Argo', 'version' => '1.3 Drive', 'year' => 2023, 'combustible' => 'gasolina'],
            ['marca' => 'Renault', 'modelo' => 'Logan', 'version' => '1.6 Authentique', 'year' => 2021, 'combustible' => 'gasolina'],
            ['marca' => 'Peugeot', 'modelo' => '308', 'version' => '1.6 Active', 'year' => 2022, 'combustible' => 'diesel'],
        ];

        // Create sample PAS users
        $pasList = [];
        for ($i = 0; $i < 5; $i++) {
            $pasList[] = Pas::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => bcrypt('password'),
            ]);
        }

        // Create opportunities
        foreach ($vehicles as $vehicle) {
            $riskSnapshot = RiskSnapshot::create(array_merge($vehicle, [
                'uso' => fake()->randomElement(['particular', 'comercial', 'taxi']),
                'codigo_postal' => '1425',
                'dni' => fake()->numerify('########'),
                'edad_conductor' => fake()->dateTimeBetween('-60 years', '-18 years'),
            ]));

            $coveragePreference = CoveragePreference::create([
                'preference' => fake()->randomElement(['all_risk', 'basic', 'third_party']),
                'metadata' => [
                    'deductible' => fake()->randomElement([0, 500, 1000]),
                    'limit' => fake()->randomElement([50000, 100000, 200000]),
                ],
            ]);

            $status = fake()->randomElement(['pending', 'assigned', 'resolved', 'expired', 'no_pas']);

            $opportunity = Opportunity::create([
                'risk_snapshot_id' => $riskSnapshot->id,
                'coverage_preference_id' => $coveragePreference->id,
                'external_quote_id' => fake()->uuid(),
                'status' => $status,
                'expires_at' => fake()->dateTimeBetween('+1 hour', '+72 hours'),
                'assignment_count' => 0,
            ]);

            // Add assignments for assigned/resolved opportunities
            if (in_array($status, ['assigned', 'resolved'])) {
                $count = fake()->numberBetween(1, min(3, count($pasList)));
                $selectedPas = fake()->randomElements($pasList, $count);
                foreach ($selectedPas as $pas) {
                    OpportunityAssignment::create([
                        'opportunity_id' => $opportunity->id,
                        'pas_id' => $pas->id,
                        'status' => fake()->randomElement(['active', 'resolved', 'expired', 'cancelled']),
                        'assigned_at' => now()->subHours(fake()->numberBetween(1, 24)),
                        'expires_at' => now()->addHours(fake()->numberBetween(1, 30)),
                    ]);
                }
            }
        }
    }
}
