<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('risk_settings', function (Blueprint $table) {
            // Add regression level thresholds (percentages 0-100)
            $table->decimal('regression_low_threshold', 5, 2)->default(33.33)->after('high_threshold');
            $table->decimal('regression_high_threshold', 5, 2)->default(66.67)->after('regression_low_threshold');
        });
    }

    public function down(): void
    {
        Schema::table('risk_settings', function (Blueprint $table) {
            $table->dropColumn(['regression_low_threshold', 'regression_high_threshold']);
        });
    }
};
