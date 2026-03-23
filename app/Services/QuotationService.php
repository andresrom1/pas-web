<?php

namespace App\Services;

use App\Repositories\QuotationRepository;
use App\Models\OpportunityAssignment;
use App\Models\Quotation;
use App\Jobs\NotifyExternalBackendJob;

class QuotationService
{
    public function __construct(
        protected PasRatingService $ratingService,
        protected QuotationRepository $quotationRepo
    ) {
    }

    /**
     * Resolve an assignment by saving quotations and updating metrics.
     *
     * @param OpportunityAssignment $assignment
     * @param array $quotationsData
     * @return void
     */
    public function resolveAssignment(OpportunityAssignment $assignment, array $quotationsData): void
    {
        // 1. Persist data via Repository
        $this->quotationRepo->saveResolveData($assignment, $quotationsData);

        // 2. Business logic: Update PAS Metrics
        $now = now();
        $secondsTaken = $now->diffInSeconds($assignment->assigned_at);

        $pas = $assignment->pas;
        $pas->increment('total_closures');

        if ($secondsTaken <= 600) { // On time if <= 10 min
            $pas->increment('on_time_closures');
        }

        // Calculate new average response time
        $currentTotalSeconds = $pas->avg_response_seconds * ($pas->total_closures - 1);
        $newAvg = ($currentTotalSeconds + $secondsTaken) / ($pas->total_closures ?: 1);

        $pas->update([
            'avg_response_seconds' => (int) $newAvg
        ]);

        // 3. Update Rating
        $this->ratingService->calculateRating($pas);

        // 4. Dispatch Webhook Job to External Backend Chat IA
        NotifyExternalBackendJob::dispatch($assignment->opportunity, $quotationsData);
    }
}
