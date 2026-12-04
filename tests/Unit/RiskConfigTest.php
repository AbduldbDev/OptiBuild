<?php

it('defines the system scope years in the right order', function () {
    $scope = config('risk.scope_years');

    expect($scope['from'])->toBeInt()
        ->and($scope['to'])->toBeInt()
        ->and($scope['from'])->toBeLessThan($scope['to']);
});

it('defines a complete and consistent factor catalogue', function () {
    $factors = config('risk.factors');

    expect($factors)->toBeArray()->not->toBeEmpty();

    foreach ($factors as $key => $factor) {
        expect($factor)->toHaveKeys(['label', 'scale', 'model', 'category'])
            ->and(config("risk.scales.{$factor['scale']}"))->toBeArray()
            ->and(config("risk.models.{$factor['model']}.categories.{$factor['category']}"))->toBeArray();

        expect(config("risk.models.{$factor['model']}.categories.{$factor['category']}.indicators"))
            ->toHaveKey($key);
    }
});

it('uses factor scales with the five ordinal levels', function () {
    foreach (config('risk.scales') as $scale => $labels) {
        expect(array_keys($labels))->toBe([1, 2, 3, 4, 5], "Scale {$scale} should have five levels");
    }
});

it('uses one-to-five option scales for the rated form fields', function () {
    foreach ([
        'design_changes',
        'scope_adjustments',
        'permit_issues',
        'material_delivery_status',
        'subcontractor_performance',
        'cash_flow_status',
    ] as $option) {
        expect(array_keys(config("risk.options.{$option}")))->toBe([1, 2, 3, 4, 5], "Option {$option} should have five levels");
    }
});

it('normalises the weights of every model and category to one', function () {
    foreach (config('risk.models') as $model => $definition) {
        expect($definition)->toHaveKeys(['label', 'categories']);

        $categoryWeights = array_column($definition['categories'], 'weight');
        expect(round(array_sum($categoryWeights), 4))->toBe(1.0, "Category weights for {$model} should sum to 1");

        foreach ($definition['categories'] as $category => $configCategory) {
            expect($configCategory)->toHaveKeys(['label', 'weight', 'indicators']);
            expect(round(array_sum($configCategory['indicators']), 4))
                ->toBe(1.0, "Indicator weights for {$model}.{$category} should sum to 1");

            foreach ($configCategory['indicators'] as $weight) {
                expect($weight)->toBeGreaterThan(0.0);
            }
        }
    }
});

it('only references indicators that the scoring engine knows about', function () {
    $coreIndicators = [
        'schedule_slippage',
        'timeline_lag',
        'delays_encountered',
        'subcontractor',
        'workforce_shortage',
        'delivery_status',
        'equipment_unavailable',
        'cash_flow',
        'budget_gap',
        'weather_delays',
        'permit_issues',
        'material_variance',
        'labor_variance',
        'equipment_variance',
        'design_changes',
        'scope_adjustments',
    ];

    $known = array_merge($coreIndicators, array_keys(config('risk.factors')));

    foreach (config('risk.models') as $model => $definition) {
        foreach ($definition['categories'] as $category => $configCategory) {
            foreach (array_keys($configCategory['indicators']) as $indicator) {
                expect($known)->toContain($indicator);
            }
        }
    }
});

it('provides project type and Laguna location options', function () {
    $types = config('risk.options.project_type');
    expect($types)->toHaveKeys(['housing', 'road', 'bridge', 'drainage', 'public_building', 'other']);

    $locations = config('risk.laguna_municipalities');
    expect($locations)->toBeArray()->not->toBeEmpty()
        ->and($locations)->toBe(array_values(array_unique($locations)))
        ->and($locations)->toContain('Calamba City')
        ->and($locations)->toContain('Santa Rosa City');
});

it('defines ascending fallback risk levels that end at 100', function () {
    $levels = config('risk.levels');

    expect($levels)->toBeArray()->not->toBeEmpty();

    $previous = 0;
    foreach ($levels as $level) {
        expect($level)->toHaveKeys(['max', 'label', 'interpretation'])
            ->and($level['max'])->toBeGreaterThan($previous)
            ->and(config("risk.summaries.{$level['label']}"))->toBeString();

        $previous = $level['max'];
    }

    expect($previous)->toBe(100);
});

it('defines consistent scalar model defaults', function () {
    expect(config('risk.r_squared'))->toHaveKeys(['disruption', 'cost'])
        ->and(config('risk.r_squared_thresholds'))->toHaveKeys(['strong', 'moderate'])
        ->and(config('risk.overall_weights'))->toHaveKeys(['disruption', 'cost'])
        ->and(config('risk.overall_weights.disruption') + config('risk.overall_weights.cost'))->toBe(1.0)
        ->and(config('risk.r_squared_thresholds.strong'))->toBeGreaterThan(config('risk.r_squared_thresholds.moderate'))
        ->and(config('risk.recommendation_threshold'))->toBeLessThan(config('risk.high_threshold'));
});

it('keeps the fallback levels aligned with the seeded thresholds', function () {
    $levels = config('risk.levels');

    expect($levels[0]['label'])->toBe('Very Low')
        ->and($levels[0]['max'])->toBe(20)
        ->and($levels[2]['label'])->toBe('Moderate')
        ->and($levels[2]['max'])->toBe(60)
        ->and($levels[4]['label'])->toBe('Very High')
        ->and($levels[4]['max'])->toBe(100);
});

it('defines a complete 6x6 correlation matrix matching risk model categories', function () {
    $correlation = config('correlation');
    
    expect($correlation)->toHaveKeys(['overall_rho', 'matrix', 'bands'])
        ->and($correlation['overall_rho'])->toBeFloat()
        ->and($correlation['matrix'])->toBeArray()->toHaveCount(6)
        ->and($correlation['bands'])->toBeArray();
    
    $disruptionCategories = array_keys(config('risk.models.disruption.categories'));
    $costCategories = array_keys(config('risk.models.cost.categories'));
    
    expect($disruptionCategories)->toHaveCount(6)
        ->and($costCategories)->toHaveCount(6);
    
    // Verify all disruption categories exist in matrix
    foreach ($disruptionCategories as $dKey) {
        expect($correlation['matrix'])->toHaveKey($dKey);
        expect($correlation['matrix'][$dKey])->toHaveCount(6);
        
        // Verify all cost categories exist for each disruption category
        foreach ($costCategories as $cKey) {
            expect($correlation['matrix'][$dKey])->toHaveKey($cKey);
            expect($correlation['matrix'][$dKey][$cKey])->toBeFloat();
        }
    }
});
