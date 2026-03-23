<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PdfParserService
{
    /**
     * Parse a PDF file using OpenAI's vision capabilities
     *
     * @param UploadedFile $pdf
     * @return ParseResult
     */
    public function parsePdf(UploadedFile $pdf): ParseResult
    {
        $startTime = microtime(true);

        try {
            // 1. Convert PDF to base64
            $path = $pdf->path();
            Log::info("[PdfParser] Processing file: {$path}, Size: " . filesize($path));

            $base64Pdf = base64_encode(file_get_contents($path));

            // 2. Call OpenAI API
            Log::info("[PdfParser] Calling OpenAI API...");
            $response = $this->callOpenAI($base64Pdf);
            Log::info("[PdfParser] OpenAI Response received.");

            // 3. Extract JSON from response
            $extractedJson = $this->extractJsonFromResponse($response);

            // 4. Validate schema
            $this->validateSchema($extractedJson);

            $processingTime = round((microtime(true) - $startTime) * 1000);

            Log::info('[PdfParser] Success', [
                'processing_time_ms' => $processingTime,
                'confidence' => $extractedJson['confidence_score'] ?? null,
            ]);

            return new ParseResult(
                success: true,
                data: $extractedJson,
                processingTime: $processingTime,
                confidenceScore: $extractedJson['confidence_score'] ?? null
            );

        } catch (\Exception $e) {
            Log::error('[PdfParser] Failed hard:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return new ParseResult(
                success: false,
                error: $e->getMessage(),
                processingTime: round((microtime(true) - $startTime) * 1000)
            );
        }
    }

    /**
     * Call OpenAI API with PDF
     *
     * @param string $base64Pdf
     * @return array
     * @throws \RuntimeException
     */
    private function callOpenAI(string $base64Pdf): array
    {
        $response = Http::withOptions(['verify' => false]) // Disable SSL verification for local dev
            ->withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.key'),
                'Content-Type' => 'application/json',
            ])
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-5.2'), // ✅ gpt-5.2
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => $this->getExtractionPrompt(),
                            ],
                            [
                                'type' => 'file',           // ✅ era image_url, no funciona para PDFs
                                'file' => [
                                    'filename' => 'quotation.pdf',
                                    'file_data' => "data:application/pdf;base64,{$base64Pdf}",
                                ],
                            ],
                        ],
                    ],
                ],
                'max_completion_tokens' => 4096,
                'temperature' => 0.1,
            ]);

        if (!$response->successful()) {
            Log::error("[PdfParser] OpenAI API Error: " . $response->body());
            throw new \RuntimeException("OpenAI API error: {$response->status()} - {$response->body()}");
        }

        return $response->json();
    }

    /**
     * Extract JSON from OpenAI response
     *
     * @param array $openaiResponse
     * @return array
     * @throws \RuntimeException
     */
    private function extractJsonFromResponse(array $openaiResponse): array
    {
        $content = $openaiResponse['choices'][0]['message']['content'] ?? '';

        // Remove markdown code blocks if present
        $content = preg_replace('/```json\s*|\s*```/', '', $content);
        $content = trim($content);

        $decoded = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Invalid JSON from OpenAI: ' . json_last_error_msg());
        }

        return $decoded;
    }

    /**
     * Validate extracted data schema
     *
     * @param array $data
     * @return void
     * @throws \InvalidArgumentException
     */
    private function validateSchema(array $data): void
    {
        $required = ['company', 'coverage_type', 'monthly_price', 'normalized_grade'];

        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new \InvalidArgumentException("Missing required field: {$field}");
            }
        }

        // Validate normalized_grade
        $validGrades = ['liability', 'basic', 'third_party_complete', 'all_risk'];
        if (!in_array($data['normalized_grade'], $validGrades)) {
            throw new \InvalidArgumentException("Invalid normalized_grade: {$data['normalized_grade']}");
        }
    }

    /**
     * Get extraction prompt from file
     *
     * @return string
     */
    private function getExtractionPrompt(): string
    {
        $promptPath = resource_path('prompts/pdf_extraction_prompt.txt');

        if (!file_exists($promptPath)) {
            return $this->getInlinePrompt();
        }

        return file_get_contents($promptPath);
    }

    /**
     * Fallback inline prompt
     *
     * @return string
     */
    private function getInlinePrompt(): string
    {
        return <<<'PROMPT'
Extrae información de esta cotización de seguro de auto argentina y devuelve SOLO JSON válido:

{
  "company": "<nombre de la aseguradora>",
  "coverage_type": "<tipo de cobertura completo>",
  "monthly_price": <precio mensual como número sin símbolos>,
  "annual_price": <precio anual como número o null>,
  "titulo": "<código del plan si existe>",
  "marketing_title": "<título comercial si existe>",
  "normalized_grade": "<clasificación: liability|basic|third_party_complete|all_risk>",
  "sum_insured_text": "<suma asegurada como aparece>",
  "features_tags": ["<lista de coberturas principales>"],
  "details": {
    "<Nombre Cobertura>": "<Descripción con límites>"
  },
  "external_code": "<código del producto si existe>",
  "external_quote_id": "<ID de cotización si existe>",
  "confidence_score": <0.0 a 1.0, tu confianza en la extracción>
}

CLASIFICACIÓN (normalized_grade):
- liability: SOLO Responsabilidad Civil
- basic: RC + (Robo Total O Incendio Total)
- third_party_complete: RC + Robo + Incendio + (Cristales O Granizo)
- all_risk: Cobertura completa incluyendo daños propios

REGLAS IMPORTANTES:
- NO inventes información que no esté en el PDF
- El precio debe ser numérico limpio (sin $, sin comas, sin puntos de miles)
- Si no estás seguro de algún campo, baja el confidence_score
- features_tags debe ser un array de strings simples
- details debe ser un objeto con pares clave-valor
PROMPT;
    }
}

/**
 * Parse result value object
 */
class ParseResult
{
    public function __construct(
        public bool $success,
        public ?array $data = null,
        public ?string $error = null,
        public ?int $processingTime = null,
        public ?float $confidenceScore = null
    ) {
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}