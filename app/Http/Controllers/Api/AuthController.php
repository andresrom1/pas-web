<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login PAS
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $pas = Pas::where('email', $request->email)->first();

        if (!$pas || !Hash::check($request->password, $pas->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales son incorrectas.'],
            ]);
        }

        if (!$pas->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Tu cuenta está desactivada.'],
            ]);
        }

        // Revoke previous tokens
        $pas->tokens()->delete();

        // Create new token
        $token = $pas->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'token' => $token,
            'pas' => [
                'id' => $pas->id,
                'name' => $pas->name,
                'email' => $pas->email,
                'rating_score' => $pas->rating_score,
            ],
        ]);
    }

    /**
     * Logout PAS
     */
    public function logout(Request $request)
    {
        $pas = $request->user();

        // Delete current token
        $pas->currentAccessToken()->delete();

        // Clear FCM token and mark as unavailable
        $pas->update(['fcm_token' => null]);
        $pas->session?->update([
            'is_available' => false,
            'available_since' => null,
        ]);

        return response()->json([
            'message' => 'Sesión cerrada exitosamente.',
        ]);
    }

    /**
     * Register FCM token
     */
    public function registerFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $request->user()->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return response()->json([
            'message' => 'Token FCM registrado exitosamente.',
        ]);
    }

    /**
     * Get current PAS profile
     */
    public function profile(Request $request)
    {
        $pas = $request->user();

        return response()->json([
            'id' => $pas->id,
            'name' => $pas->name,
            'email' => $pas->email,
            'rating_score' => $pas->rating_score,
            'total_closures' => $pas->total_closures,
            'on_time_closures' => $pas->on_time_closures,
            'avg_response_seconds' => $pas->avg_response_seconds,
            'total_offered' => $pas->total_offered,
            'total_accepted' => $pas->total_accepted,
            'is_available' => $pas->session?->is_available ?? false,
        ]);
    }
}
