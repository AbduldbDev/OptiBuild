<?php

use App\Models\RiskLevel;
use App\Models\RiskSetting;
use App\Services\RiskAssessmentService;

function scoringInput(array $overrides = []): array
{
    return array_merge([
        'start_date' => '2024-01-01',
        'target_completion_date' => '2025-12-31',
        'assessment_date' => '2025-06-01',
        'planned_completion' => 100,
        'actual_completion' => 100,
        'budget_utilized' => 0,
        'delays_count' => 0,
        'design_changes' => 1,
        'scope_adjustments' => 1,
        'permit_issues' => 1,
        'weather_delay_days' => 0,
        'material_cost_variance' => 0,
        'labor_cost_variance' => null,
        'equipment_cost_variance' => null,
        'required_workforce' => 100,
        'available_workforce' => 100,
        'equipment_availability' => 100,
        'material_delivery_status' => 1,
        'subcontractor_performance' => 1,
        'cash_flow_status' => 1,
        'factors' => array_fill_keys(array_keys(config('risk.factors')), 1),
    ], $overrides);
}

function worstCaseInput(): array
{
    return scoringInput([
        'planned_completion' => 100,
        'actual_completion' => 0,
        'budget_utilized' => 100,
        'delays_count' => 10,
        'design_changes' => 5,
        'scope_adjustments' => 5,
        'permit_issues' => 5,
        'weather_delay_days' => 30,
        'material_cost_variance' => 20,
        'labor_cost_variance' => 20,
        'equipment_cost_variance' => 20,
        'required_workforce' => 100,
        'available_workforce' => 0,
        'equipment_availability' => 0,
        'material_delivery_status' => 5,
        'subcontractor_performance' => 5,
        'cash_flow_status' => 5,
        'factors' => array_fill_keys(array_keys(config('risk.factors')), 5),
    ]);
}

function assessWith(array $input): array
{
    return app(RiskAssessmentService::class)->assess($input);
}

it('uses the deployed disruption regression equation', function () {
    $result = assessWith(scoringInput([
        'factors' => array_fill_keys(array_keys(config('risk.factors')), 3),
    ]));

    expect($result['disruption']['regression'])->not->toBeNull()
        ->and($result['disruption']['regression']['intercept'])->toBe(0.0)
        ->and($result['disruption']['regression']['coefficients'])->toHaveKeys([
            'project_management',
            'labor',
            'material_supply',
            'financial',
            'environmental',
            'political',
        ])
        ->and($result['disruption']['regression']['domain_means'])->toHaveKey('project_management')
        ->and($result['disruption']['score'])->toBe(50.0);
});

it('scores a best-case project at the bottom of the scale', function () {
    $result = assessWith(scoringInput());

    expect($result['disruption']['score'])->toBe(0.0)
        ->and($result['cost']['score'])->toBe(0.0)
        ->and($result['overall']['score'])->toBe(0.0)
        ->and($result['overall']['level'])->toBe('Very Low');
});

it('scores a worst-case project at the top of the scale', function () {
    $result = assessWith(worstCaseInput());

    expect($result['disruption']['score'])->toBe(100.0)
        ->and($result['cost']['score'])->toBe(100.0)
        ->and($result['overall']['score'])->toBe(100.0)
        ->and($result['overall']['level'])->toBe('Very High');
});

it('reports model reliability from the configured R squared values', function () {
    $result = assessWith(scoringInput());

    expect($result['disruption']['reliability'])->toBe('Strong fit')
        ->and($result['cost']['reliability'])->toBe('Moderate fit');
});

it('excludes a blank optional variance instead of treating it as zero', function () {
    $factors = array_fill_keys(array_keys(config('risk.factors')), 1);
    $factors['wage_increases'] = 5;
    $factors['overtime'] = 5;
    $factors['subcontracted_labor_cost'] = 5;

    $base = [
        'available_workforce' => 0,
        'factors' => $factors,
    ];

    $withoutValue = assessWith(scoringInput($base + ['labor_cost_variance' => null]));
    $withZero = assessWith(scoringInput($base + ['labor_cost_variance' => 0]));

    expect($withoutValue['cost']['categories']['labor_costs']['score'])->toBe(100.0)
        ->and($withZero['cost']['categories']['labor_costs']['score'])->toBe(65.0)
        ->and($withoutValue['cost']['score'])->toBeGreaterThan($withZero['cost']['score']);
});

it('uses the configured overall weights to combine the two models', function () {
    // Cost-only drivers: disruption stays at 0 while cost overrun rises.
    $input = scoringInput([
        'design_changes' => 5,
        'scope_adjustments' => 5,
        'material_cost_variance' => 20,
        'labor_cost_variance' => 20,
        'equipment_cost_variance' => 20,
    ]);

    $default = assessWith($input);

    RiskSetting::create(array_merge(RiskSetting::defaults(), [
        'overall_weight_disruption' => 1,
        'overall_weight_cost' => 0,
    ]));

    $disruptionOnly = assessWith($input);

    expect($disruptionOnly['overall']['score'])->toBe($disruptionOnly['disruption']['score'])
        ->and($default['overall']['score'])->not->toBe($disruptionOnly['overall']['score']);
});

it('builds recommendations only for categories at or above the threshold', function () {
    $low = assessWith(scoringInput());
    $high = assessWith(worstCaseInput());

    expect($low['recommendations'])->toBeArray()->toBeEmpty()
        ->and($high['recommendations'])->not->toBeEmpty();

    foreach ($high['recommendations'] as $recommendation) {
        expect($recommendation['score'])->toBeGreaterThanOrEqual(61)
            ->and($recommendation['severity'])->toBe('high')
            ->and($recommendation['actions'])->not->toBeEmpty();
    }

    $scores = array_column($high['recommendations'], 'score');
    $sorted = $scores;
    rsort($sorted);
    expect($scores)->toBe($sorted);
});

it('sorts recommendations from highest to lowest score', function () {
    $result = assessWith(scoringInput([
        'design_changes' => 4,
        'scope_adjustments' => 4,
        'permit_issues' => 3,
        'planned_completion' => 100,
        'actual_completion' => 40,
        'available_workforce' => 40,
    ]));

    $scores = array_column($result['recommendations'], 'score');
    $sorted = $scores;
    rsort($sorted);

    expect($scores)->toBe($sorted);
});

it('classifies scores with the levels stored in the database', function () {
    RiskLevel::query()->delete();

    RiskLevel::create([
        'label' => 'Acceptable',
        'max_score' => 50,
        'color' => 'emerald',
        'interpretation' => 'Fine.',
        'summary' => 'Acceptable risk.',
    ]);
    RiskLevel::create([
        'label' => 'Unacceptable',
        'max_score' => 100,
        'color' => 'red',
        'interpretation' => 'Not fine.',
        'summary' => 'Unacceptable risk.',
    ]);

    $low = assessWith(scoringInput());
    $high = assessWith(worstCaseInput());

    expect($low['overall']['level'])->toBe('Acceptable')
        ->and($high['overall']['level'])->toBe('Unacceptable');
});

it('places every category in a scored assessment', function () {
    $result = assessWith(scoringInput());

    expect($result['disruption']['categories'])->toHaveKeys(array_keys(config('risk.models.disruption.categories')))
        ->and($result['cost']['categories'])->toHaveKeys(array_keys(config('risk.models.cost.categories')));

    foreach ($result['disruption']['categories'] as $category) {
        expect($category)->toHaveKeys(['label', 'weight', 'score', 'level', 'indicators']);
    }
});
