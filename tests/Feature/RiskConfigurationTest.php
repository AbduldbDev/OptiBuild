<?php

use App\Models\RiskCap;
use App\Models\RiskLevel;
use App\Models\RiskRecommendation;
use App\Models\RiskSetting;

function riskSettingsPayload(array $overrides = []): array
{
    return array_merge([
        'r_squared_disruption' => 0.72,
        'r_squared_cost' => 0.68,
        'r_squared_strong' => 0.70,
        'r_squared_moderate' => 0.50,
        'overall_weight_disruption' => 0.50,
        'overall_weight_cost' => 0.50,
        'recommendation_threshold' => 41,
        'high_threshold' => 61,
        'remarks' => 'Adjusted in tests',
    ], $overrides);
}

function weightsPayload(): array
{
    $weights = [];

    foreach (config('risk.models') as $model => $definition) {
        foreach ($definition['categories'] as $category => $configCategory) {
            $weights[$model][$category] = [
                'weight' => $configCategory['weight'],
                'indicators' => $configCategory['indicators'],
            ];
        }
    }

    return ['weights' => $weights];
}

function recommendationPayload(array $overrides = []): array
{
    return array_merge([
        'category_key' => 'project_management',
        'severity' => 'moderate',
        'action' => 'Hold a weekly coordination meeting.',
        'is_active' => '1',
        'sort_order' => 1,
    ], $overrides);
}

it('shows the configuration hub to an administrator', function () {
    $this->actingAs(adminUser())
        ->get(route('settings'))
        ->assertOk()
        ->assertSee('System Configuration')
        ->assertSee('Risk Recommendations')
        ->assertSee('Risk Levels')
        ->assertSee('Risk Caps');
});

it('shows the current risk settings', function () {
    $this->actingAs(adminUser())
        ->get(route('risk-settings.edit'))
        ->assertOk()
        ->assertSee('0.72');
});

it('creates a new settings version when values change', function () {
    $this->actingAs(adminUser())
        ->put(route('risk-settings.update'), riskSettingsPayload([
            'recommendation_threshold' => 45,
            'high_threshold' => 65,
        ]))
        ->assertRedirect(route('risk-settings.edit'));

    expect(RiskSetting::count())->toBe(2);

    $latest = RiskSetting::latestVersion();
    expect($latest->recommendation_threshold)->toBe(45)
        ->and($latest->high_threshold)->toBe(65)
        ->and($latest->user_id)->not->toBeNull();
});

it('does not create a version when nothing changed', function () {
    $this->actingAs(adminUser())
        ->put(route('risk-settings.update'), riskSettingsPayload())
        ->assertRedirect(route('risk-settings.edit'));

    expect(RiskSetting::count())->toBe(1);
});

it('validates risk settings', function () {
    $this->actingAs(adminUser())
        ->put(route('risk-settings.update'), [
            'r_squared_disruption' => 2,
            'r_squared_cost' => -1,
            'r_squared_strong' => 0.4,
            'r_squared_moderate' => 0.6,
            'overall_weight_disruption' => 2,
            'overall_weight_cost' => -1,
            'recommendation_threshold' => 80,
            'high_threshold' => 70,
        ])
        ->assertSessionHasErrors([
            'r_squared_disruption',
            'r_squared_cost',
            'r_squared_strong',
            'overall_weight_disruption',
            'overall_weight_cost',
            'high_threshold',
        ]);
});

it('shows the weights editor', function () {
    $this->actingAs(adminUser())
        ->get(route('risk-settings.weights.edit'))
        ->assertOk()
        ->assertSee('Project Management Practices');
});

it('saves a new version when weights change', function () {
    $payload = weightsPayload();
    $payload['weights']['disruption']['project_management']['weight'] = 0.5;

    $this->actingAs(adminUser())
        ->put(route('risk-settings.weights.update'), $payload)
        ->assertRedirect(route('risk-settings.weights.edit'));

    expect(RiskSetting::count())->toBe(2);

    $latest = RiskSetting::latestVersion();
    expect((float) $latest->model_weights['disruption']['project_management']['weight'])->toBe(0.5);
});

it('does not create a version when weights are unchanged', function () {
    $this->actingAs(adminUser())
        ->put(route('risk-settings.weights.update'), weightsPayload())
        ->assertRedirect(route('risk-settings.weights.edit'));

    expect(RiskSetting::count())->toBe(1);
});

it('lists and filters recommendations', function () {
    RiskRecommendation::create([
        'category_key' => 'labor',
        'severity' => 'high',
        'action' => 'Bring in additional skilled crews immediately.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $this->actingAs(adminUser())
        ->get(route('risk-recommendations.index', ['category' => 'labor']))
        ->assertOk()
        ->assertSee('additional skilled crews');
});

it('creates a recommendation', function () {
    $this->actingAs(adminUser())
        ->post(route('risk-recommendations.store'), recommendationPayload())
        ->assertRedirect(route('risk-recommendations.index'));

    $this->assertDatabaseHas('risk_recommendations', [
        'category_key' => 'project_management',
        'severity' => 'moderate',
        'action' => 'Hold a weekly coordination meeting.',
        'is_active' => true,
    ]);
});

it('updates a recommendation', function () {
    $recommendation = RiskRecommendation::create([
        'category_key' => 'labor',
        'severity' => 'moderate',
        'action' => 'Existing recommendation.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $this->actingAs(adminUser())
        ->put(route('risk-recommendations.update', $recommendation->id), recommendationPayload([
            'category_key' => 'labor',
            'action' => 'Updated recommendation text.',
        ]))
        ->assertRedirect(route('risk-recommendations.index'));

    expect($recommendation->fresh()->action)->toBe('Updated recommendation text.');
});

it('deletes a recommendation', function () {
    $recommendation = RiskRecommendation::create([
        'category_key' => 'labor',
        'severity' => 'moderate',
        'action' => 'To be removed.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $this->actingAs(adminUser())
        ->delete(route('risk-recommendations.delete', $recommendation->id))
        ->assertRedirect();

    $this->assertDatabaseMissing('risk_recommendations', ['id' => $recommendation->id]);
});

it('validates a recommendation', function () {
    $this->actingAs(adminUser())
        ->post(route('risk-recommendations.store'), [
            'category_key' => 'not-a-category',
            'severity' => 'critical',
            'action' => 'no',
        ])
        ->assertSessionHasErrors(['category_key', 'severity', 'action']);
});

it('lists risk levels', function () {
    $this->actingAs(adminUser())
        ->get(route('risk-levels.index'))
        ->assertOk()
        ->assertSee('Very Low')
        ->assertSee('Very High');
});

it('creates a risk level', function () {
    $this->actingAs(adminUser())
        ->post(route('risk-levels.store'), [
            'label' => 'Minimal',
            'max_score' => 10,
            'color' => 'sky',
            'interpretation' => 'Almost no risk.',
            'summary' => 'Almost no risk detected.',
        ])
        ->assertRedirect(route('risk-levels.index'));

    $this->assertDatabaseHas('risk_levels', ['label' => 'Minimal', 'max_score' => 10]);
});

it('updates a risk level', function () {
    $level = RiskLevel::where('max_score', 20)->firstOrFail();

    $this->actingAs(adminUser())
        ->put(route('risk-levels.update', $level->id), [
            'label' => 'Negligible',
            'max_score' => 20,
            'color' => 'emerald',
            'interpretation' => 'Negligible risk.',
            'summary' => 'Negligible risk detected.',
        ])
        ->assertRedirect(route('risk-levels.index'));

    expect($level->fresh()->label)->toBe('Negligible');
});

it('validates a risk level', function () {
    $this->actingAs(adminUser())
        ->post(route('risk-levels.store'), [
            'label' => '',
            'max_score' => 20,
            'color' => 'purple',
            'interpretation' => '',
            'summary' => '',
        ])
        ->assertSessionHasErrors(['label', 'max_score', 'color', 'interpretation', 'summary']);
});

it('refuses to delete the level that ends at 100', function () {
    $top = RiskLevel::where('max_score', 100)->firstOrFail();

    $this->actingAs(adminUser())
        ->from(route('risk-levels.index'))
        ->delete(route('risk-levels.delete', $top->id))
        ->assertRedirect(route('risk-levels.index'))
        ->assertSessionHas('errors');

    $this->assertDatabaseHas('risk_levels', ['id' => $top->id]);
});

it('deletes a lower risk level', function () {
    $level = RiskLevel::where('max_score', 20)->firstOrFail();

    $this->actingAs(adminUser())
        ->delete(route('risk-levels.delete', $level->id))
        ->assertRedirect();

    $this->assertDatabaseMissing('risk_levels', ['id' => $level->id]);
});

it('lists risk caps', function () {
    $this->actingAs(adminUser())
        ->get(route('risk-caps.index'))
        ->assertOk()
        ->assertSee('Schedule Slippage');
});

it('updates a risk cap', function () {
    $cap = RiskCap::where('key', 'schedule_slippage_points')->firstOrFail();

    $this->actingAs(adminUser())
        ->put(route('risk-caps.update', $cap->id), ['value' => 25])
        ->assertRedirect(route('risk-caps.index'));

    expect((float) $cap->fresh()->value)->toBe(25.0);
});

it('validates a risk cap', function () {
    $cap = RiskCap::where('key', 'schedule_slippage_points')->firstOrFail();

    $this->actingAs(adminUser())
        ->put(route('risk-caps.update', $cap->id), ['value' => 0])
        ->assertSessionHasErrors('value');
});
