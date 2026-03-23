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
        Schema::create('risk_snapshots', function (Blueprint $table) {
            $table->id();

            // Snapshot del vehículo
            $table->string('marca');
            $table->string('modelo');
            $table->string('version');
            $table->integer('year');

            // Factores de riesgo
            $table->string('combustible');
            $table->string('uso');
            $table->string('codigo_postal');

            // Snapshot del conductor
            $table->string('dni')->nullable();
            $table->date('edad_conductor')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_snapshots');
    }
};
