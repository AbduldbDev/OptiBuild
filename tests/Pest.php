<?php

use App\Models\Project;
use App\Models\RiskAssessment;
use App\Models\User;
use Database\Seeders\RiskCapSeeder;
use Database\Seeders\RiskLevelSeeder;
use Database\Seeders\RiskRecommendationSeeder;
use Database\Seeders\RiskSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/

pest()->extend(Tests\TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function () {
        // AI feedback must never call a real provider during tests.
        config([
            'risk.ai.enabled' => false,
            'risk.ai.providers.gemini.key' => null,
        ]);

        // Risk scoring/classification/recommendations are database-driven.
        // Unit tests never migrate, so the tables will not exist there.
        if (! Schema::hasTable('risk_settings')) {
            return;
        }

        $this->seed([
            RiskSettingSeeder::class,
            RiskCapSeeder::class,
            RiskLevelSeeder::class,
            RiskRecommendationSeeder::class,
        ]);
    })
    ->in('Feature');

// Unit tests get the Laravel container (config(), app(), ...) but no database.
pest()->extend(Tests\TestCase::class)->in('Unit');

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

/**
 * A verified regular user.
 */
function regularUser(array $attributes = []): User
{
    return User::factory()->create($attributes);
}

/**
 * A verified administrator.
 */
function adminUser(array $attributes = []): User
{
    return User::factory()->admin()->create($attributes);
}

/**
 * A valid project payload for the projects.store endpoint.
 */
function projectPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laguna Road Rehabilitation',
        'project_type' => 'road',
        'location' => 'Calamba City',
        'contractor' => 'ACME Builders Inc.',
        'project_manager' => 'Jane Dela Cruz',
        'start_date' => '2024-01-01',
        'target_completion_date' => '2025-12-31',
        'total_budget' => 2500000,
        'status' => 'active',
        'description' => 'Rehabilitation of a two-kilometre municipal road.',
    ], $overrides);
}

/**
 * Create a project directly (bypassing the HTTP layer).
 */
function makeProject(User $user, array $overrides = []): Project
{
    return Project::create(array_merge([
        'user_id' => $user->id,
        'name' => 'Sample Project ' . fake()->unique()->numberBetween(1000, 9999),
        'project_type' => 'road',
        'location' => 'Calamba City',
        'contractor' => 'ACME Builders Inc.',
        'project_manager' => 'Jane Dela Cruz',
        'start_date' => '2024-01-01',
        'target_completion_date' => '2025-12-31',
        'total_budget' => 2500000,
        'status' => 'active',
        'description' => 'Sample project used by the test suite.',
    ], $overrides));
}

/**
 * A valid risk assessment form payload (validation-complete).
 */
function assessmentPayload(array $overrides = []): array
{
    return array_merge([
        'assessment_date' => '2025-06-01',
        'planned_completion' => 80,
        'actual_completion' => 60,
        'budget_utilized' => 85,
        'delays_count' => 4,
        'design_changes' => 3,
        'scope_adjustments' => 3,
        'permit_issues' => 3,
        'weather_delay_days' => 10,
        'material_cost_variance' => 8,
        'labor_cost_variance' => 5,
        'equipment_cost_variance' => null,
        'required_workforce' => 100,
        'available_workforce' => 80,
        'equipment_availability' => 75,
        'material_delivery_status' => 3,
        'subcontractor_performance' => 3,
        'cash_flow_status' => 3,
        'remarks' => 'Test assessment.',
        'privacy_consent' => '1',
    ], $overrides);
}

/**
 * Create a stored assessment directly (bypassing the scoring engine).
 */
function makeAssessment(User $user, ?Project $project = null, array $overrides = []): RiskAssessment
{
    $project ??= makeProject($user);

    return RiskAssessment::create(array_merge([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'project_name' => $project->name,
        'project_type' => $project->project_type,
        'start_date' => $project->start_date->toDateString(),
        'target_completion_date' => $project->target_completion_date->toDateString(),
        'assessment_date' => '2025-06-01',
        'total_budget' => $project->total_budget,
        'project_location' => $project->location,
        'contractor' => $project->contractor,
        'project_manager' => $project->project_manager,
        'planned_completion' => 80,
        'actual_completion' => 60,
        'budget_utilized' => 85,
        'delays_count' => 4,
        'design_changes' => 3,
        'scope_adjustments' => 3,
        'permit_issues' => 3,
        'material_cost_variance' => 8,
        'labor_cost_variance' => 5,
        'equipment_cost_variance' => null,
        'weather_delay_days' => 10,
        'required_workforce' => 100,
        'available_workforce' => 80,
        'equipment_availability' => 75,
        'material_delivery_status' => 3,
        'subcontractor_performance' => 3,
        'cash_flow_status' => 3,
        'factor_ratings' => [
            'planning_accuracy' => 2,
            'coordination_level' => 2,
            'steel_cement_price_change' => 3,
        ],
        'disruption_risk' => 35.5,
        'disruption_level' => 'Low',
        'cost_overrun_risk' => 45.0,
        'cost_overrun_level' => 'Moderate',
        'overall_risk' => 40.25,
        'overall_level' => 'Low',
        'disruption_r2' => 0.72,
        'cost_r2' => 0.68,
        'disruption_breakdown' => [
            'project_management' => [
                'label' => 'Project Management Practices',
                'weight' => 0.25,
                'score' => 35.5,
                'level' => 'Low',
                'indicators' => [],
            ],
        ],
        'cost_breakdown' => [
            'material_price' => [
                'label' => 'Material Price Fluctuations',
                'weight' => 0.30,
                'score' => 45.0,
                'level' => 'Moderate',
                'indicators' => [],
            ],
        ],
        'recommendations' => [],
        'summary' => 'Minor risks were detected. Keep monitoring the indicators.',
        'privacy_consent_at' => now(),
    ], $overrides));
}

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});
