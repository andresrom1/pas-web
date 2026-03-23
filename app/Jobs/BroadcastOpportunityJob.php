<?php

namespace App\Jobs;

use App\Events\OpportunityAvailable;
use App\Models\Opportunity;
use App\Models\Pas;
use App\Services\PasRatingService;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BroadcastOpportunityJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $opportunity;
    protected $tier; // 1, 2, or 3

    /**
     * Create a new job instance.
     */
    public function __construct(Opportunity $opportunity, int $tier = 1)
    {
        $this->opportunity = $opportunity;
        $this->tier = $tier;
    }

    /**
     * Execute the job.
     */
    public function handle(PasRatingService $ratingService, NotificationService $notificationService): void
    {
        Log::info("[BroadcastOpportunityJob] Starting job for Opportunity ID: {$this->opportunity->id}, Tier: {$this->tier}");

        // 1. Check if opportunity is still pending
        $this->opportunity->refresh();
        if ($this->opportunity->status !== 'pending' || $this->opportunity->expires_at <= now()) {
            Log::warning("[BroadcastOpportunityJob] Opportunity ID: {$this->opportunity->id} is not pending or expired. Status: {$this->opportunity->status}");
            return;
        }

        // 2. Get PAS in current tier
        $minRating = match ($this->tier) {
            1 => 80,
            2 => 60,
            3 => 0,
        };
        $maxRating = match ($this->tier) {
            1 => 1000, // Allow ratings above 100
            2 => 80,
            3 => 60,
        };

        $eligiblePas = Pas::available()
            ->where('rating_score', '>=', $minRating)
            ->where('rating_score', '<', $maxRating)
            // Exclude PAS who already rejected this
            ->whereDoesntHave('rejections', function ($q) {
                $q->where('opportunity_id', $this->opportunity->id);
            })
            ->get();

        Log::info("[BroadcastOpportunityJob] Found " . $eligiblePas->count() . " eligible PAS for Opportunity ID: {$this->opportunity->id} in Tier: {$this->tier}");

        if ($eligiblePas->isNotEmpty()) {
            // 3. Broadcast to current tier
            // Note: In a real app, since Reverb is used, we might broadcast to a public channel
            // or specific private channels. For simplicity, we trigger the event.
            broadcast(new OpportunityAvailable($this->opportunity));

            // 4. Send FCM Push notifications
            foreach ($eligiblePas as $pas) {
                /** @var Pas $pas */
                $pas->increment('total_offered');

                $notificationService->sendPush(
                    $pas,
                    "🚗 Nueva Oportunidad",
                    "Un {$this->opportunity->riskSnapshot->marca} {$this->opportunity->riskSnapshot->modelo} busca cotización.",
                    ['opportunity_id' => $this->opportunity->id]
                );
            }
        }

        // 4. Schedule next tier if more exist
        if ($this->tier < 3) {
            self::dispatch($this->opportunity, $this->tier + 1)->delay(now()->addSeconds(2));
        } else {
            // If no PAS were found in any tier after 30 mins, notice is already handled by ExpireOpportunityJob
        }
    }
}
