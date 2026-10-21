<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_recommendations', function (Blueprint $table) {
            $table->id();
            $table->string('category_key', 60);              // e.g. project_management, political_cost
            $table->string('severity', 10);                  // moderate | high
            $table->text('action');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Not unique on purpose: a category + severity can have several recommendations.
            $table->index(['category_key', 'severity', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_recommendations');
    }
};
