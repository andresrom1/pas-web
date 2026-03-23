<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('fcm_token')->nullable();
            
            // Rating metrics
            $table->decimal('rating_score', 5, 2)->default(50);
            $table->unsignedInteger('total_closures')->default(0);
            $table->unsignedInteger('on_time_closures')->default(0);
            $table->unsignedInteger('avg_response_seconds')->default(0);
            $table->unsignedInteger('total_offered')->default(0);
            $table->unsignedInteger('total_accepted')->default(0);
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pas');
    }
};
