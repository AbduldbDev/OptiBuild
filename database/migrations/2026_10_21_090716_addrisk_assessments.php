<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Additive migration: safe to run on a database that already has assessments.
 * NOTE: ->change() needs Laravel 11+, or doctrine/dbal on Laravel 10 and below.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            // "As of" date used for the timeline calculation (lets past projects be assessed correctly)
            $table->date('assessment_date')->nullable()->after('project_manager');

            // Ordinal 1-5 ratings for the Table 1 / Table 2 indicators: {"planning_accuracy": 3, ...}
            $table->json('factor_ratings')->nullable()->after('cash_flow_status');

            // Data-privacy consent (Ethical Considerations)
            $table->timestamp('privacy_consent_at')->nullable()->after('remarks');

            // Close-out: actual outcomes, used later to validate prediction accuracy (MAD)
            $table->unsignedInteger('actual_delay_days')->nullable()->after('privacy_consent_at');
            $table->decimal('actual_cost_overrun_percent', 6, 2)->nullable()->after('actual_delay_days');
            $table->timestamp('closed_at')->nullable()->after('actual_cost_overrun_percent');
        });

        // Optional variances: blank must mean "not provided", not 0%.
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->decimal('labor_cost_variance', 6, 2)->nullable()->default(null)->change();
            $table->decimal('equipment_cost_variance', 6, 2)->nullable()->default(null)->change();
        });

        // Backfill the as-of date for existing rows.
        DB::table('risk_assessments')->whereNull('assessment_date')->update([
            'assessment_date' => DB::raw('DATE(created_at)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->dropColumn([
                'assessment_date',
                'factor_ratings',
                'privacy_consent_at',
                'actual_delay_days',
                'actual_cost_overrun_percent',
                'closed_at',
            ]);
        });
    }
};
