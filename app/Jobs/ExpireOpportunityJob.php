<?php

namespace App\Jobs;

use App\Models\Opportunity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExpireOpportunityJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $opportunityId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $opportunityId)
    {
        $this->opportunityId = $opportunityId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $opportunity = Opportunity::find($this->opportunityId);

        if (!$opportunity || $opportunity->status !== 'pending') {
            return;
        }

        // If it was already assigned, we wait for ExpireAssignmentJob to handle it.
        // If it's pending and expired, we mark as expired.
        if ($opportunity->expires_at <= now()) {
            $opportunity->update([
                'status' => 'expired'
            ]);

            // TODO: Notify admin/backend chat about failure to match
        }
    }
}
