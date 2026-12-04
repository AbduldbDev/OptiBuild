<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('r_squared_disruption', 5, 4);
            $table->decimal('r_squared_cost', 5, 4);
            $table->decimal('r_squared_strong', 5, 4);
            $table->decimal('r_squared_moderate', 5, 4);
            $table->decimal('overall_weight_disruption', 5, 4);
            $table->decimal('overall_weight_cost', 5, 4);
            $table->unsignedTinyInteger('recommendation_threshold');
            $table->unsignedTinyInteger('high_threshold');
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_settings');
    }
};
