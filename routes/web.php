<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuotationWebController;
use App\Http\Controllers\OpportunitiesAdminController;
use App\Http\Controllers\OpportunitiesController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    // Stats del PAS logueado
    $stats = [
        'total_assignments' => \App\Models\OpportunityAssignment::where('pas_id', $user->id)->count(),
        'resolved'          => \App\Models\OpportunityAssignment::where('pas_id', $user->id)->where('status', 'resolved')->count(),
        'active'            => \App\Models\OpportunityAssignment::where('pas_id', $user->id)->where('status', 'active')->count(),
        'acceptance_rate'   => (function () use ($user) {
            $total    = \App\Models\OpportunityAssignment::where('pas_id', $user->id)->count();
            $resolved = \App\Models\OpportunityAssignment::where('pas_id', $user->id)->where('status', 'resolved')->count();
            return $total > 0 ? (int) round($resolved / $total * 100) : 0;
        })(),
    ];

    $recent = \App\Models\OpportunityAssignment::where('pas_id', $user->id)
        ->with(['opportunity.riskSnapshot', 'opportunity.coveragePreference'])
        ->latest('assigned_at')
        ->limit(5)
        ->get();

    return Inertia::render('Dashboard', [
        'stats'               => $stats,
        'recent_assignments'  => $recent,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Oportunidades del PAS
    Route::get('/opportunities', [OpportunitiesController::class, 'index'])
        ->name('opportunities.index');

    // Opportunity Quotation View (Accessed via Mobile App link)
    Route::get('/opportunities/{assignment}', [QuotationWebController::class, 'show'])
        ->name('opportunity.show');

    // Submit Quotations (Web)
    Route::post('/opportunities/{assignment}/quotations', [QuotationWebController::class, 'store'])
        ->name('assignments.quotations.store');

    // Upload PDF for parsing
    Route::post('/opportunities/{assignment}/upload-pdf', [QuotationWebController::class, 'uploadPdf'])
        ->name('opportunity.upload-pdf');
});

// Admin Panel Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/pas', function () {
        return view('admin.pas');
    })->name('pas');
    
    // Opportunities Admin Routes
    Route::get('/opportunities', [OpportunitiesAdminController::class, 'index'])
        ->name('opportunities.index');
    Route::put('/opportunities/{opportunity}/expires-at', [OpportunitiesAdminController::class, 'updateExpiresAt'])
        ->name('opportunities.update-expires-at');
    Route::put('/opportunities/{opportunity}/status', [OpportunitiesAdminController::class, 'updateStatus'])
        ->name('opportunities.update-status');
    Route::post('/opportunities/{opportunity}/dispatch', [OpportunitiesAdminController::class, 'dispatch'])
        ->name('opportunities.dispatch');
    Route::post('/opportunities/{opportunity}/dispatch-now', [OpportunitiesAdminController::class, 'dispatchNow'])
        ->name('opportunities.dispatch-now');
});

require __DIR__ . '/auth.php';
