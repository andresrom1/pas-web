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
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('risk_snapshot_id')->constrained('risk_snapshots');
            $table->foreignId('coverage_preference_id')->constrained('coverage_preferences');

            $table->enum('status', [
                'pending',      // Esperando PAS
                'assigned',     // Asignada a un PAS
                'resolved',     // Cotizaciones cargadas
                'expired',      // Expiró después de 30 min
                'no_pas'        // No había PAS disponibles
            ])->default('pending');

            $table->string('external_quote_id')->nullable()->after('coverage_preference_id')->index();

            $table->timestamp('expires_at'); // 30 min desde creación
            $table->unsignedInteger('assignment_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
