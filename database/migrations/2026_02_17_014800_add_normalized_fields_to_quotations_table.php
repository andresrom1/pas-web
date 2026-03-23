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
        Schema::table('quotations', function (Blueprint $table) {
            // PDF tracking
            $table->string('pdf_path')->nullable()->after('assignment_id');

            // Normalized fields for workflow-assistant
            $table->string('normalized_grade')->nullable();
            $table->string('titulo')->nullable();
            $table->string('marketing_title')->nullable();
            $table->string('sum_insured_text')->nullable();
            $table->json('features_tags')->nullable();
            $table->string('external_code')->nullable();
            $table->string('external_quote_id')->nullable();

            // AI metadata
            $table->decimal('confidence_score', 3, 2)->nullable();
            $table->timestamp('parsed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropColumn([
                'pdf_path',
                'normalized_grade',
                'titulo',
                'marketing_title',
                'sum_insured_text',
                'features_tags',
                'external_code',
                'external_quote_id',
                'confidence_score',
                'parsed_at',
            ]);
        });
    }
};
