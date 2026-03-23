<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OpportunityAssignment;
use App\Models\Quotation;
use App\Services\PasRatingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Services\QuotationService;

class QuotationController extends Controller
{
    public function __construct(
        protected QuotationService $quotationService
    ) {
    }

    /**
     * Submit quotations for an assignment
     */
    public function store(Request $request, $assignmentId)
    {
        $request->validate([
            'quotations' => 'required|array|min:2|max:3',
            'quotations.*.company' => 'required|string',
            'quotations.*.coverage_type' => 'required|string',
            'quotations.*.monthly_price' => 'required|numeric',
            'quotations.*.annual_price' => 'nullable|numeric',
            'quotations.*.details' => 'nullable|array',
        ]);

        $assignment = OpportunityAssignment::with('opportunity', 'pas')->findOrFail($assignmentId);

        if ($assignment->status !== 'active' || $assignment->expires_at <= now()) {
            return response()->json([
                'message' => 'Esta asignación ya no está activa o ha expirado.',
            ], 403);
        }

        $this->quotationService->resolveAssignment($assignment, $request->quotations);

        return response()->json([
            'message' => 'Cotizaciones enviadas exitosamente. ¡Excelente trabajo!',
        ]);
    }
}
