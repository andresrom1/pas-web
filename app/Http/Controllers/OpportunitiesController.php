<?php

namespace App\Http\Controllers;

use App\Models\OpportunityAssignment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OpportunitiesController extends Controller
{
    /**
     * Oportunidades asignadas al PAS autenticado.
     */
    public function index(Request $request)
    {
        $assignments = OpportunityAssignment::query()
            ->where('pas_id', $request->user()->id)
            ->with([
                'opportunity.riskSnapshot',
                'opportunity.coveragePreference',
            ])
            ->latest('assigned_at')
            ->paginate(15);

        // Estadísticas para el dashboard
        $stats = [
            'total_assignments' => OpportunityAssignment::where('pas_id', $request->user()->id)->count(),
            'resolved'          => OpportunityAssignment::where('pas_id', $request->user()->id)->where('status', 'resolved')->count(),
            'active'            => OpportunityAssignment::where('pas_id', $request->user()->id)->where('status', 'active')->count(),
            'acceptance_rate'   => $this->acceptanceRate($request->user()->id),
        ];

        return Inertia::render('Opportunities/Index', [
            'assignments' => $assignments,
            'stats'       => $stats,
        ]);
    }

    private function acceptanceRate(int $pasId): int
    {
        $total    = OpportunityAssignment::where('pas_id', $pasId)->count();
        $resolved = OpportunityAssignment::where('pas_id', $pasId)->where('status', 'resolved')->count();

        return $total > 0 ? (int) round($resolved / $total * 100) : 0;
    }
}
