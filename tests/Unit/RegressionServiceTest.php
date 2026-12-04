<?php

use App\Services\RegressionService;

test('cost overrun regression with all ratings equal to 1', function () {
    $service = new RegressionService();
    
    // Cost overrun regression uses DISRUPTION model domains
    $disruptionFactors = array_keys(array_filter(config('risk.factors'), fn($f) => $f['model'] === 'disruption'));
    
    $ratings = [];
    foreach ($disruptionFactors as $factor) {
        $ratings[$factor] = 1;
    }
    
    $result = $service->calculateCostOverrun($ratings);
    
    expect($result['y'])->toBe(1.4362);
    expect($result['score'])->toBe(10.91);
    expect($result['level'])->toBe('Low');
});

test('cost overrun regression with all ratings equal to 3', function () {
    $service = new RegressionService();
    
    $disruptionFactors = array_keys(array_filter(config('risk.factors'), fn($f) => $f['model'] === 'disruption'));
    
    $ratings = [];
    foreach ($disruptionFactors as $factor) {
        $ratings[$factor] = 3;
    }
    
    $result = $service->calculateCostOverrun($ratings);
    
    expect($result['y'])->toBe(3.1572);
    expect($result['score'])->toBe(53.93);
    expect($result['level'])->toBe('Moderate');
});

test('cost overrun regression with all ratings equal to 5', function () {
    $service = new RegressionService();
    
    $disruptionFactors = array_keys(array_filter(config('risk.factors'), fn($f) => $f['model'] === 'disruption'));
    
    $ratings = [];
    foreach ($disruptionFactors as $factor) {
        $ratings[$factor] = 5;
    }
    
    $result = $service->calculateCostOverrun($ratings);
    
    expect($result['y'])->toBe(4.8782);
    expect($result['score'])->toBeGreaterThanOrEqual(96.94)->toBeLessThanOrEqual(96.96); // Allow rounding variance
    expect($result['level'])->toBe('High');
});

test('cost overrun regression throws exception when rating is missing', function () {
    $service = new RegressionService();
    
    // Provide incomplete ratings (missing some required domains)
    $ratings = [
        'steel_price_fluctuation' => 3,
        'cement_price_increase' => 3,
    ];
    
    $service->calculateCostOverrun($ratings);
})->throws(\InvalidArgumentException::class, 'Missing domain mean');

test('level classification follows thresholds', function () {
    $service = new RegressionService();
    $method = new ReflectionMethod($service, 'classifyLevel');
    $method->setAccessible(true);
    
    expect($method->invoke($service, 10.0))->toBe('Low');
    expect($method->invoke($service, 33.32))->toBe('Low');
    expect($method->invoke($service, 33.33))->toBe('Moderate');
    expect($method->invoke($service, 50.0))->toBe('Moderate');
    expect($method->invoke($service, 66.66))->toBe('Moderate');
    expect($method->invoke($service, 66.67))->toBe('High');
    expect($method->invoke($service, 100.0))->toBe('High');
});

test('disruption regression with all ratings equal to 3 returns valid result', function () {
    // Enable disruption regression with mock coefficients for testing
    config([
        'regression.disruption' => [
            'enabled' => true,
            'intercept' => 0.5,
            'coefficients' => [
                'project_management' => 0.1,
                'labor' => 0.1,
                'material_supply' => 0.1,
                'financial' => 0.1,
                'environmental' => 0.1,
                'political' => 0.1,
            ],
            'r_squared' => 0.75,
            'uses_model' => 'disruption',
        ],
    ]);
    
    $service = new RegressionService();
    
    $disruptionFactors = array_keys(array_filter(config('risk.factors'), fn($f) => $f['model'] === 'disruption'));
    
    $ratings = [];
    foreach ($disruptionFactors as $factor) {
        $ratings[$factor] = 3;
    }
    
    $result = $service->calculateDisruption($ratings);
    
    expect($result)->not->toBeNull();
    expect($result['score'])->toBeGreaterThanOrEqual(0)->toBeLessThanOrEqual(100);
    expect($result['level'])->toBeIn(['Low', 'Moderate', 'High']);
});
