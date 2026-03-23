<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\QuotationController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Public Routes ---
Route::post('/pas/login', [AuthController::class, 'login']);

// --- Webhooks (External Backend) ---
Route::post('/webhooks/opportunity', [WebhookController::class, 'receiveOpportunity']);

// --- Protected Routes (PAS only) ---
Route::middleware('auth:sanctum')->group(function () {

    // Auth & Profile
    Route::post('/pas/logout', [AuthController::class, 'logout']);
    Route::post('/pas/fcm-token', [AuthController::class, 'registerFcmToken']);
    Route::get('/pas/profile', [AuthController::class, 'profile']);

    // Availability
    Route::post('/pas/available', [AvailabilityController::class, 'setAvailable']);
    Route::post('/pas/unavailable', [AvailabilityController::class, 'setUnavailable']);
    Route::post('/pas/heartbeat', [AvailabilityController::class, 'heartbeat']);

    // Opportunities & Quotations
    Route::get('/opportunities/current', [OpportunityController::class, 'current']);
    Route::post('/opportunities/{opportunity}/accept', [OpportunityController::class, 'accept']);
    Route::post('/opportunities/{opportunity}/reject', [OpportunityController::class, 'reject']);
    Route::get('/opportunities/history', [OpportunityController::class, 'history']);
    Route::post('/assignments/{assignment}/quotations', [QuotationController::class, 'store']);

});
