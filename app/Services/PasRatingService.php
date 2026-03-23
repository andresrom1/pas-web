<?php

namespace App\Services;

use App\Models\Pas;

class PasRatingService
{
    /**
     * Calculate and update PAS rating based on performance metrics.
     */
    public function calculateRating(Pas $pas): float
    {
        // Weights defined in architecture
        $w_closure = 0.5;    // 50% - Cierres a tiempo
        $w_speed = 0.3;      // 30% - Velocidad
        $w_acceptance = 0.2; // 20% - Tasa aceptación

        // 1. On-time closure rate (0-100)
        $closure_rate = $pas->total_closures > 0
            ? ($pas->on_time_closures / $pas->total_closures) * 100
            : 50; // Default for new PAS

        // 2. Speed score (normalized to 0-100, max 600s = 10 min)
        // Faster = higher score. 0s = 100, 600s = 0.
        $speed_score = $pas->avg_response_seconds > 0
            ? max(0, 100 - ($pas->avg_response_seconds / 6))
            : 50;

        // 3. Acceptance rate (0-100)
        $acceptance_rate = $pas->total_offered > 0
            ? ($pas->total_accepted / $pas->total_offered) * 100
            : 50;

        $new_rating = ($closure_rate * $w_closure)
            + ($speed_score * $w_speed)
            + ($acceptance_rate * $w_acceptance);

        $pas->update([
            'rating_score' => $new_rating
        ]);

        return (float) $new_rating;
    }

    /**
     * Get broadcast delay for a PAS based on their rating.
     * Tier 1: >= 80 (Immediate)
     * Tier 2: >= 60 (+2 seconds)
     * Tier 3: < 60 (+4 seconds)
     */
    public function getBroadcastDelay(Pas $pas): int
    {
        $rating = $pas->rating_score;

        if ($rating >= 80)
            return 0;
        if ($rating >= 60)
            return 2;
        return 4;
    }
}
