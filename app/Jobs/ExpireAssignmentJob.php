<?php

namespace App\Jobs;

use App\Events\AssignmentExpired;
use App\Models\OpportunityAssignment;
use App\Models\PasRejection;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ExpireAssignmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $assignmentId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $assignmentId)
    {
        $this->assignmentId = $assignmentId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $assignment = OpportunityAssignment::with('opportunity', 'pas')->find($this->assignmentId);

        if (!$assignment || $assignment->status !== 'active') {
            return;
        }

        DB::transaction(function () use ($assignment) {
            // 1. Mark assignment as expired
            $assignment->update([
                'status' => 'expired'
            ]);

            // 2. Add to rejections so it doesn't show up again for this PAS
            PasRejection::firstOrCreate([
                'opportunity_id' => $assignment->opportunity_id,
                'pas_id' => $assignment->pas_id,
            ], [
                'rejected_at' => now(),
            ]);

            // 3. Return opportunity to pending if total time < 30 min
            $opportunity = $assignment->opportunity;
            if ($opportunity->expires_at > now()) {
                $opportunity->update([
                    'status' => 'pending'
                ]);

                // 4. Re-broadcast immediately
                BroadcastOpportunityJob::dispatch($opportunity);
            } else {
                $opportunity->update([
                    'status' => 'expired'
                ]);
            }

            // 5. Notify PAS via WebSocket
            broadcast(new AssignmentExpired($assignment->opportunity_id, $assignment->pas_id));
        });
    }
}
