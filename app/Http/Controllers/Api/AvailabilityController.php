<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PasSession;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    /**
     * Mark PAS as available
     */
    public function setAvailable(Request $request)
    {
        $pas = $request->user();

        $session = PasSession::updateOrCreate(
            ['pas_id' => $pas->id],
            [
                'is_available' => true,
                'available_since' => now(),
                'last_heartbeat' => now(),
            ]
        );

        return response()->json([
            'message' => 'Ahora estás disponible para recibir oportunidades.',
            'is_available' => true,
        ]);
    }

    /**
     * Mark PAS as unavailable
     */
    public function setUnavailable(Request $request)
    {
        $pas = $request->user();

        $session = PasSession::updateOrCreate(
            ['pas_id' => $pas->id],
            [
                'is_available' => false,
                'available_since' => null,
                'last_heartbeat' => now(),
            ]
        );

        return response()->json([
            'message' => 'Ya no recibirás nuevas oportunidades.',
            'is_available' => false,
        ]);
    }

    /**
     * Heartbeat - keep session alive
     */
    public function heartbeat(Request $request)
    {
        $pas = $request->user();

        $session = PasSession::where('pas_id', $pas->id)->first();

        if ($session) {
            $session->update([
                'last_heartbeat' => now(),
            ]);
        }

        return response()->json([
            'message' => 'Heartbeat recibido.',
            'is_available' => $session?->is_available ?? false,
        ]);
    }
}
