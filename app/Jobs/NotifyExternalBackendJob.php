<?php

namespace App\Jobs;

use App\Models\Opportunity;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotifyExternalBackendJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected Opportunity $opportunity,
        protected array $quotations
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationService $notificationService): void
    {
        Log::info("[NotifyExternalBackendJob] Processing webhook for Opportunity ID: {$this->opportunity->id}");

        $success = $notificationService->notifyExternalBackend($this->opportunity, $this->quotations);

        if (!$success) {
            Log::error("[NotifyExternalBackendJob] Failed to notify external backend for Opportunity ID: {$this->opportunity->id}");
            // We could throw an exception here if we want Laravel to retry the job
            // throw new \Exception("Webhook delivery failed");
        }
    }
}
