<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            // The rule-based `recommendations` column is untouched; AI output lives separately.
            $table->json('ai_feedback')->nullable()->after('recommendations');
            $table->string('ai_status')->default('none')->after('ai_feedback'); // none | completed | failed | unavailable
            $table->string('ai_model')->nullable()->after('ai_status');
            $table->timestamp('ai_generated_at')->nullable()->after('ai_model');
        });
    }


    public function down(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->dropColumn(['ai_feedback', 'ai_status', 'ai_model', 'ai_generated_at']);
        });
    }
};
