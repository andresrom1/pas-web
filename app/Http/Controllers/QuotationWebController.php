<?php

namespace App\Http\Controllers;

use App\Models\OpportunityAssignment;
use App\Models\Quotation;
use App\Services\PasRatingService;
use App\Services\PdfParserService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Services\QuotationService;

class QuotationWebController extends Controller
{
    public function __construct(
        protected QuotationService $quotationService
    ) {
    }

    /**
     * Show the quotation form for a PAS
     */
    public function show($assignmentId)
    {
        $assignment = OpportunityAssignment::with([
            'opportunity.riskSnapshot',
            'opportunity.coveragePreference',
            'pas'
        ])->findOrFail($assignmentId);

        // Check if expired or resolved
        if ($assignment->status !== 'active' || $assignment->expires_at <= now()) {
            return Inertia::render('Opportunities/Status', [
                'status' => $assignment->status,
                'opportunity' => $assignment->opportunity,
            ]);
        }

        return Inertia::render('Opportunities/Show', [
            'assignment' => [
                'id' => $assignment->id,
                'expires_at' => $assignment->expires_at,
                'risk_snapshot' => $assignment->opportunity->riskSnapshot,
                'coverage_preference' => $assignment->opportunity->coveragePreference,
            ],
            'flash' => [
                'message' => session('message'),
                'error' => session('error'),
            ]
        ]);
    }

    /**
     * Upload and parse PDF quotation
     */
    public function uploadPdf(Request $request, $assignmentId)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf|max:10240', // 10MB
        ]);

        $assignment = OpportunityAssignment::findOrFail($assignmentId);

        if ($assignment->status !== 'active' || $assignment->expires_at <= now()) {
            return response()->json(['error' => 'Assignment expired or inactive'], 403);
        }


        Log::info("[QuotationWebController] Uploading PDF for assignment {$assignmentId}");

        // Parse PDF with OpenAI
        try {
            $parseResult = app(PdfParserService::class)->parsePdf($request->file('pdf'));
        } catch (\Exception $e) {
            Log::error("[QuotationWebController] Service execution failed: " . $e->getMessage());
            return response()->json(['error' => 'Service error: ' . $e->getMessage()], 500);
        }

        if (!$parseResult->isSuccess()) {
            return response()->json([
                'success' => false,
                'error' => $parseResult->getError()
            ], 422);
        }

        // Store PDF
        $path = $request->file('pdf')->store('pdfs/quotations', 'public');

        // Return parsed data with PDF path
        return response()->json([
            'success' => true,
            'data' => array_merge($parseResult->getData(), [
                'pdf_path' => $path,
                'confidence_score' => $parseResult->confidenceScore,
                'parsed_at' => now()->toIso8601String(),
            ]),
        ]);
    }

    /**
     * Store quotations and resolve the assignment
     */
    public function store(Request $request, $assignmentId)
    {
        $request->validate([
            'quotations' => 'required|array|min:2|max:3',
            'quotations.*.company' => 'required|string',
            'quotations.*.coverage_type' => 'required|string',
            'quotations.*.monthly_price' => 'required|numeric',
            'quotations.*.annual_price' => 'nullable|numeric',
            'quotations.*.normalized_grade' => 'nullable|string',
            'quotations.*.pdf_path' => 'nullable|string',
            'quotations.*.features_tags' => 'nullable|array',
            'quotations.*.titulo' => 'nullable|string',
            'quotations.*.marketing_title' => 'nullable|string',
            'quotations.*.sum_insured_text' => 'nullable|string',
            'quotations.*.external_code' => 'nullable|string',
            'quotations.*.external_quote_id' => 'nullable|string',
            'quotations.*.confidence_score' => 'nullable|numeric',
            'quotations.*.details' => 'nullable|array',
        ]);

        $assignment = OpportunityAssignment::with('opportunity', 'pas')->findOrFail($assignmentId);

        if ($assignment->status !== 'active' || $assignment->expires_at <= now()) {
            return redirect()->route('opportunity.show', $assignmentId)
                ->with('error', 'Esta asignación ya no está activa o ha expirado.');
        }

        $this->quotationService->resolveAssignment($assignment, $request->quotations);

        return redirect()->route('opportunity.show', $assignmentId)
            ->with('message', 'Cotizaciones enviadas exitosamente.');
    }
}
