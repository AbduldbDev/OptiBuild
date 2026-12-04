<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            // Add columns for regression data (stored as JSON for flexibility)
            $table->json('disruption_regression')->nullable()->after('disruption_breakdown');
            $table->json('cost_regression')->nullable()->after('cost_breakdown');
        });
    }

    public function down(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->dropColumn(['disruption_regression', 'cost_regression']);
        });
    }
};
