<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\OpportunityAssignment;
use App\Models\PasRejection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpportunityController extends Controller
{
    /**
     * Get current active assignment
     */
    public function current(Request $request)
    {
        $pas = $request->user();

        $assignment = OpportunityAssignment::with([
            'opportunity.riskSnapshot',
            'opportunity.coveragePreference'
        ])
            ->where('pas_id', $pas->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        if (!$assignment) {
            return response()->json([
                'assignment' => null,
            ]);
        }

        return response()->json([
            'assignment' => [
                'id' => $assignment->id,
                'opportunity_id' => $assignment->opportunity_id,
                'assigned_at' => $assignment->assigned_at,
                'expires_at' => $assignment->expires_at,
                'time_remaining_seconds' => now()->diffInSeconds($assignment->expires_at, false),
                'risk_snapshot' => $assignment->opportunity->riskSnapshot,
                'coverage_preference' => $assignment->opportunity->coveragePreference,
                'frontend_url' => config('app.url') . '/opportunities/' . $assignment->id,
            ],
        ]);
    }

    /**
     * Accept opportunity
     */
    public function accept(Request $request, $opportunityId)
    {
        $pas = $request->user();

        return DB::transaction(function () use ($pas, $opportunityId) {
            // Check if PAS already has an active assignment
            $existingAssignment = OpportunityAssignment::where('pas_id', $pas->id)
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->exists();

            if ($existingAssignment) {
                return response()->json([
                    'message' => 'Ya tienes una oportunidad activa.',
                ], 409);
            }

            // Lock opportunity for update
            $opportunity = Opportunity::lockForUpdate()->find($opportunityId);

            if (!$opportunity) {
                return response()->json([
                    'message' => 'Oportunidad no encontrada.',
                ], 404);
            }

            // Check if opportunity is still available
            if ($opportunity->status !== 'pending') {
                return response()->json([
                    'message' => 'Esta oportunidad ya fue tomada por otro PAS.',
                ], 409);
            }

            if ($opportunity->expires_at <= now()) {
                return response()->json([
                    'message' => 'Esta oportunidad ya expiró.',
                ], 410);
            }

            // Create assignment
            $assignment = OpportunityAssignment::create([
                'opportunity_id' => $opportunity->id,
                'pas_id' => $pas->id,
                'status' => 'active',
                'assigned_at' => now(),
                'expires_at' => now()->addMinutes(30),
            ]);

            /**
            *Hay dos fechas de exipracion (exires_at)
            * 1. Una que se muestra en la app movil, y es el tiempo que la oportunidad se muestra a los pas.
            *2. Y otra es el tiempo que tiene un pas para gestionar la oportunidad ya aceptada en la app movil

            *en pas-we OpportunityController tenemos lo siguiente:
            *            $assignment = OpportunityAssignment::create([
            *                'opportunity_id' => $opportunity->id,
            *                'pas_id' => $pas->id,
            *                'status' => 'active',
            *                'assigned_at' => now(),
            *                'expires_at' => now()->addMinutes(10), //esta es la expiracion que tiene un pas para gestionar una oportunidad ya aceptada en la app movil. Este valor debe provenir de workflow_manager
            *            ]);
            *Maximo cuidado. Workflow_manager ya envia una valor exires_at, y corresponda al tiempo que la opportunity esta disponible en la app movil
            *La tarea es que workflow-manager provea las dos fechas de expiracion.
            **/

            // Update opportunity
            $opportunity->update([
                'status' => 'assigned',
                'assignment_count' => $opportunity->assignment_count + 1,
            ]);

            // Update PAS metrics
            $pas->increment('total_accepted');

            // Dispatch expiration job (10 min)
            \App\Jobs\ExpireAssignmentJob::dispatch($assignment->id)->delay($assignment->expires_at);

            // Broadcast that opportunity is taken
            broadcast(new \App\Events\OpportunityTaken($opportunity->id));

            // Load relationships
            $assignment->load(['opportunity.riskSnapshot', 'opportunity.coveragePreference']);

            return response()->json([
                'message' => 'Oportunidad aceptada exitosamente.',
                'assignment' => [
                    'id' => $assignment->id,
                    'opportunity_id' => $assignment->opportunity_id,
                    'assigned_at' => $assignment->assigned_at,
                    'expires_at' => $assignment->expires_at,
                    'risk_snapshot' => $assignment->opportunity->riskSnapshot,
                    'coverage_preference' => $assignment->opportunity->coveragePreference,
                    'frontend_url' => config('app.url') . '/opportunities/' . $assignment->id,
                ],
            ]);
        });
    }

    /**
     * Reject opportunity
     */
    public function reject(Request $request, $opportunityId)
    {
        $pas = $request->user();

        $opportunity = Opportunity::find($opportunityId);

        if (!$opportunity) {
            return response()->json([
                'message' => 'Oportunidad no encontrada.',
            ], 404);
        }

        // Record rejection
        PasRejection::firstOrCreate([
            'opportunity_id' => $opportunity->id,
            'pas_id' => $pas->id,
        ], [
            'rejected_at' => now(),
        ]);

        return response()->json([
            'message' => 'Oportunidad rechazada.',
        ]);
    }

    /**
     * Get opportunity history
     */
    public function history(Request $request)
    {
        $pas = $request->user();

        $assignments = OpportunityAssignment::with([
            'opportunity.riskSnapshot',
            'opportunity.coveragePreference'
        ])
            ->where('pas_id', $pas->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($assignments);
    }
}
