<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // Register Broadcast routes for API
        Broadcast::routes(['middleware' => ['api', 'auth:sanctum'], 'prefix' => 'api']);

        // Load channels definition
        require base_path('routes/channels.php');
    }
}
