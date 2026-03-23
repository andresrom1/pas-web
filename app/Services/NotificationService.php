<?php

namespace App\Services;

use App\Models\Pas;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send a Push Notification via FCM (HTTP v1)
     * 
     * @param Pas $pas
     * @param string $title
     * @param string $body
     * @param array $data
     * @return bool
     */
    public function sendPush(Pas $pas, string $title, string $body, array $data = []): bool
    {
        if (!$pas->fcm_token) {
            return false;
        }

        // En un entorno real, aquí usaríamos una librería o generaríamos un token OAuth2
        // con el archivo JSON de la cuenta de servicio de Firebase.
        // Simularemos el envío o usaremos el endpoint de Firebase si las credenciales existen en .env

        $projectId = env('FIREBASE_PROJECT_ID');
        $serverKey = env('FIREBASE_SERVER_KEY'); // Para legacy o v1 con proxy

        if (!$projectId) {
            Log::info("FCM Simulation: To {$pas->name} - {$title}: {$body}");
            return true;
        }

        try {
            // Ejemplo básico de payload para FCM
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey, // Legacy mode for simplicity in this demo
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                        'to' => $pas->fcm_token,
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                            'sound' => 'default',
                        ],
                        'data' => array_merge($data, [
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        ]),
                        'priority' => 'high',
                    ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("FCM Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify the external AI Agent backend that a quotation has been resolved.
     */
    public function notifyExternalBackend($opportunity, array $quotations): bool
    {
        $webhookUrl = config('services.workflow_assistant.webhook_url');

        if (!$webhookUrl || !$opportunity->external_quote_id) {
            Log::warning("[Webhook] Skipping external notification: Missing URL or External ID");
            return false;
        }

        $alternatives = collect($quotations)->map(function ($q) {
            return [
                'external_code' => $q['external_code'] ?? uniqid('sku_'),
                'external_quote_id' => $q['external_quote_id'] ?? uniqid('qid_'),
                'aseguradora' => $q['company'],
                'descripcion' => $q['coverage_type'],
                'titulo' => $q['titulo'] ?? $q['coverage_type'] ?? 'Sin título', //nunca null
                'marketing_title' => $q['marketing_title'] ?? null,
                'normalized_grade' => $q['normalized_grade'] ?? 'basic',
                'precio' => (float) $q['monthly_price'],
                'moneda' => 'ARS',
                'sum_insured_text' => $q['sum_insured_text'] ?? null,
                'features_tags' => $q['features_tags'] ?? [],
                'full_details' => $q['details'] ?? [],
            ];
        })->toArray();

        try {
            Log::info("[Webhook] Sending resolved quote back to AI Agent: {$opportunity->external_quote_id}");
            Log::info("[Webhook] Sending resolved quote back to AI Agent: {$opportunity->external_quote_id}", [
                'payload' => [
                    'quote_id' => $opportunity->external_quote_id,
                    'opportunity_id' => (string) $opportunity->id,
                    'status' => 'resolved',
                    'alternatives' => $alternatives,
                ]
            ]);
            $response = Http::acceptJson()->post($webhookUrl, [
                'quote_id' => $opportunity->external_quote_id,
                'opportunity_id' => (string) $opportunity->id,
                'status' => 'resolved',
                'alternatives' => $alternatives,
            ]);

            if ($response->successful()) {
                Log::info("[Webhook] AI Agent notified successfully");
                return true;
            }

            Log::error("[Webhook] AI Agent notification failed: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("[Webhook] AI Agent notification error: " . $e->getMessage());
            return false;
        }
    }
}
