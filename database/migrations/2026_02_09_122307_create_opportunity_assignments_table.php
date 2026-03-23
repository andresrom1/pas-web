<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('opportunity_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained()->onDelete('cascade');
            $table->foreignId('pas_id')->constrained('pas')->onDelete('cascade');

            $table->enum('status', [
                'active',       // PAS trabajando
                'resolved',     // Completó a tiempo
                'expired',      // No completó en 10 min
                'cancelled'     // Cancelado por sistema
            ])->default('active');

            $table->timestamp('assigned_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('expires_at'); // 10 min desde assigned_at

            $table->timestamps();

            $table->index(['pas_id', 'status']);
            $table->index(['opportunity_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunity_assignments');
    }
};
