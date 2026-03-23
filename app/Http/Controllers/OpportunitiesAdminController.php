<?php

namespace App\Http\Controllers;

use App\Events\OpportunityAvailable;
use App\Jobs\BroadcastOpportunityJob;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OpportunitiesAdminController extends Controller
{
    /**
     * Show opportunities management page
     */
    public function index()
    {
        $opportunities = Opportunity::query()
            ->with(['riskSnapshot', 'coveragePreference', 'assignments.pas', 'rejections'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Opportunities/Admin', [
            'opportunities' => $opportunities,
        ]);
    }

    /**
     * Update opportunity expiration date
     */
    public function updateExpiresAt(Request $request, Opportunity $opportunity)
    {
        $validated = $request->validate([
            'expires_at' => 'required|date|after:now',
        ]);

        $opportunity->update($validated);

        return redirect()->route('admin.opportunities.index')
            ->with('message', 'Fecha de expiración actualizada.');
    }

    /**
     * Update opportunity status
     */
    public function updateStatus(Request $request, Opportunity $opportunity)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,assigned,resolved,expired,no_pas',
        ]);

        $opportunity->update($validated);

        return redirect()->route('admin.opportunities.index')
            ->with('message', 'Estado actualizado.');
    }

    /**
     * Dispatch opportunity to mobile app (broadcast to all PAS)
     */
    public function dispatch(Request $request, Opportunity $opportunity)
    {
        $validated = $request->validate([
            'tier' => 'nullable|integer|in:1,2,3',
        ]);

        $tier = $validated['tier'] ?? 1;

        // Check if opportunity is still pending
        if ($opportunity->status !== 'pending' || $opportunity->expires_at <= now()) {
            return back()->with('error', 'Esta oportunidad no puede ser despachada. Debe estar en estado pendiente y no expirada.');
        }

        return DB::transaction(function () use ($opportunity, $tier) {
            // Dispatch to queue with tier-based broadcasting
            BroadcastOpportunityJob::dispatch($opportunity, $tier);

            return back()->with('message', "Oportunidad despachada al tier {$tier}.");
        });
    }

    /**
     * Dispatch opportunity immediately via event (broadcast)
     */
    public function dispatchNow(Request $request, Opportunity $opportunity)
    {
        if ($opportunity->status !== 'pending' || $opportunity->expires_at <= now()) {
            return back()->with('error', 'Esta oportunidad no puede ser despachada.');
        }

        return DB::transaction(function () use ($opportunity) {
            // Emit event directly to websocket
            event(new OpportunityAvailable($opportunity));

            return back()->with('message', 'Oportunidad despachada inmediatamente.');
        });
    }
}
