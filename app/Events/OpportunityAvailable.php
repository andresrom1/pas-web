<?php

namespace App\Events;

use App\Models\Opportunity;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OpportunityAvailable implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $opportunity;
    public $expires_in;

    /**
     * Create a new event instance.
     */
    public function __construct(Opportunity $opportunity)
    {
        $this->opportunity = $opportunity->load(['riskSnapshot', 'coveragePreference']);
        $this->expires_in = now()->diffInSeconds($opportunity->expires_at, false);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('opportunities'),
        ];
    }

    /**
     * Data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'opportunity' => [
                'id' => $this->opportunity->id,
                'risk_snapshot' => $this->opportunity->riskSnapshot,
                'coverage_preference' => $this->opportunity->coveragePreference,
                'expires_at' => $this->opportunity->expires_at,
                'expires_in' => $this->expires_in,
            ]
        ];
    }
}
