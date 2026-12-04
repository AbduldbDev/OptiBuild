<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove R² columns from risk_assessments table
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->dropColumn(['disruption_r2', 'cost_r2']);
        });

        // Remove R² columns from risk_settings table
        Schema::table('risk_settings', function (Blueprint $table) {
            $table->dropColumn([
                'r_squared_disruption',
                'r_squared_cost',
                'r_squared_strong',
                'r_squared_moderate'
            ]);
        });
    }

    public function down(): void
    {
        // Restore R² columns to risk_assessments table
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->decimal('disruption_r2', 5, 4)->after('overall_level');
            $table->decimal('cost_r2', 5, 4)->after('disruption_r2');
        });

        // Restore R² columns to risk_settings table
        Schema::table('risk_settings', function (Blueprint $table) {
            $table->decimal('r_squared_disruption', 5, 4)->after('user_id');
            $table->decimal('r_squared_cost', 5, 4)->after('r_squared_disruption');
            $table->decimal('r_squared_strong', 5, 4)->after('r_squared_cost');
            $table->decimal('r_squared_moderate', 5, 4)->after('r_squared_strong');
        });
    }
};
