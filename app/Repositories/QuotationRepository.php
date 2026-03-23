<?php

namespace App\Repositories;

use App\Models\OpportunityAssignment;
use App\Models\Quotation;
use Illuminate\Support\Facades\DB;

class QuotationRepository
{
    /**
     * Persist quotation data and update assignment/opportunity status within a transaction.
     *
     * @param OpportunityAssignment $assignment
     * @param array $quotationsData
     * @return void
     */
    public function saveResolveData(OpportunityAssignment $assignment, array $quotationsData): void
    {
        DB::transaction(function () use ($assignment, $quotationsData) {
            // 1. Save quotations
            foreach ($quotationsData as $qData) {
                Quotation::create(array_merge($qData, [
                    'assignment_id' => $assignment->id
                ]));
            }

            $now = now();

            // 2. Update Assignment
            $assignment->update([
                'status' => 'resolved',
                'resolved_at' => $now,
            ]);

            // 3. Update Opportunity
            $assignment->opportunity->update([
                'status' => 'resolved'
            ]);
        });
    }
}
