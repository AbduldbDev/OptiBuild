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
        Schema::create('risk_settings', function (Blueprint $table) {
            $table->id();

            // Who made this version (null for the seeded default)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Regression R² per model
            $table->decimal('r_squared_disruption', 5, 4);
            $table->decimal('r_squared_cost', 5, 4);

            // R² thresholds used for the reliability label
            $table->decimal('r_squared_strong', 5, 4);
            $table->decimal('r_squared_moderate', 5, 4);

            // Weight of each model in the overall risk index
            $table->decimal('overall_weight_disruption', 5, 4);
            $table->decimal('overall_weight_cost', 5, 4);

            // Recommendation thresholds (0-100)
            $table->unsignedTinyInteger('recommendation_threshold');
            $table->unsignedTinyInteger('high_threshold');

            // Optional reason for the change
            $table->string('remarks')->nullable();
            $table->json('model_weights')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_settings');
    }
};
