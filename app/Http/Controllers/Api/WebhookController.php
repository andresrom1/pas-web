<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\BroadcastOpportunityJob;
use App\Jobs\ExpireOpportunityJob;
use App\Models\CoveragePreference;
use App\Models\Opportunity;
use App\Models\RiskSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    // public function __construct(
    //     private readonly BroadcastOpportunityJob $broadcastOpportunity,
    //     private readonly ExpireOpportunityJob $expireOpportunity
    // ) {
    // }
    /**
     * Receive opportunity from Backend Chat
     */
    public function receiveOpportunity(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('[Webhook] Received opportunity payload', ['payload' => $request->all()]);

        // Validation for the new payload format from AI Agent Backend
        $request->validate([
            'quote_id' => 'required',
            'expires_at' => 'required|date',
            'coverage_preference' => 'required|string',
            'snapshot' => 'required|array',
            'snapshot.marca' => 'required|string',
            'snapshot.modelo' => 'required|string',
            'snapshot.version' => 'required|string',
            'snapshot.year' => 'required|integer',
            'snapshot.combustible' => 'required|string',
            'snapshot.uso' => 'required|string',
            'snapshot.codigo_postal' => 'required|string',
            'snapshot.dni' => 'nullable|string',
            'snapshot.edad_conductor' => 'nullable|date',
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Create Risk Snapshot from the snapshot data
            $riskSnapshot = RiskSnapshot::create([
                'marca' => $request->input('snapshot.marca'),
                'modelo' => $request->input('snapshot.modelo'),
                'version' => $request->input('snapshot.version'),
                'year' => $request->input('snapshot.year'),
                'combustible' => $request->input('snapshot.combustible'),
                'uso' => $request->input('snapshot.uso'),
                'codigo_postal' => $request->input('snapshot.codigo_postal'),
                'dni' => $request->input('snapshot.dni'),
                'edad_conductor' => $request->input('snapshot.edad_conductor'),
            ]);

            // 2. Create Coverage Preference
            $coveragePreference = CoveragePreference::create([
                'preference' => $request->input('coverage_preference'),
                'metadata' => [
                    'external_snapshot_id' => $request->input('snapshot.id'),
                ],
            ]);

            // 3. Create Opportunity
            $opportunity = Opportunity::create([
                'risk_snapshot_id' => $riskSnapshot->id,
                'coverage_preference_id' => $coveragePreference->id,
                'external_quote_id' => $request->input('quote_id'),
                'status' => 'pending',
                'expires_at' => Carbon::parse($request->input('expires_at')),
            ]);

            // 4. Dispatch Jobs
            BroadcastOpportunityJob::dispatch($opportunity);
            ExpireOpportunityJob::dispatch($opportunity->id)->delay($opportunity->expires_at);

            return response()->json([
                'message' => 'Oportunidad recibida y procesada correctamente.',
                'opportunity_id' => $opportunity->id,
                'external_quote_id' => $opportunity->external_quote_id,
            ], 201);
        });
    }
}
