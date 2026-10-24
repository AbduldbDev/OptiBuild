<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();

            $table->string('project_name');
            $table->string('project_type');
            $table->date('start_date');
            $table->date('target_completion_date');
            $table->date('assessment_date')->nullable();
            $table->decimal('total_budget', 15, 2);
            $table->string('project_location');
            $table->string('contractor');
            $table->string('project_manager');

            // Progress & budget status
            $table->decimal('planned_completion', 5, 2);
            $table->decimal('actual_completion', 5, 2);
            $table->decimal('budget_utilized', 5, 2);
            $table->unsignedInteger('delays_count')->default(0);
            $table->unsignedTinyInteger('design_changes');
            $table->unsignedTinyInteger('scope_adjustments');
            $table->unsignedTinyInteger('permit_issues');
            $table->decimal('material_cost_variance', 6, 2)->default(0);
            $table->decimal('labor_cost_variance', 6, 2)->nullable();
            $table->decimal('equipment_cost_variance', 6, 2)->nullable();
            $table->unsignedInteger('weather_delay_days')->default(0);

            $table->unsignedInteger('required_workforce');
            $table->unsignedInteger('available_workforce');
            $table->decimal('equipment_availability', 5, 2);
            $table->unsignedTinyInteger('material_delivery_status');
            $table->unsignedTinyInteger('subcontractor_performance');
            $table->unsignedTinyInteger('cash_flow_status');
            $table->json('factor_ratings')->nullable();

            $table->decimal('disruption_risk', 5, 2);
            $table->string('disruption_level');
            $table->decimal('cost_overrun_risk', 5, 2);
            $table->string('cost_overrun_level');
            $table->decimal('overall_risk', 5, 2);
            $table->string('overall_level');
            $table->decimal('disruption_r2', 5, 4);
            $table->decimal('cost_r2', 5, 4);

            $table->json('disruption_breakdown');
            $table->json('cost_breakdown');
            $table->json('recommendations');
            $table->text('summary');
            $table->json('ai_feedback')->nullable();
            $table->string('ai_status')->default('none');
            $table->string('ai_model')->nullable();
            $table->timestamp('ai_generated_at')->nullable();

            $table->unsignedInteger('actual_delay_days')->nullable();
            $table->decimal('actual_cost_overrun_percent', 7, 2)->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->text('remarks')->nullable();
            $table->timestamp('privacy_consent_at')->nullable();

            $table->softDeletes();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
