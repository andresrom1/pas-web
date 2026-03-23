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
        Schema::create('pas_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pas_id')->constrained('pas')->onDelete('cascade');
            $table->boolean('is_available')->default(false);
            $table->timestamp('available_since')->nullable();
            $table->timestamp('last_heartbeat')->nullable();
            $table->timestamps();

            $table->index(['is_available', 'last_heartbeat']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pas_sessions');
    }
};
