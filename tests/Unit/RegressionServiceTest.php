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

test('disruption regression returns null when not enabled', function () {
    $service = new RegressionService();
    
    $ratings = ['planning_accuracy' => 3];
    
    $result = $service->calculateDisruption($ratings);
    
    expect($result)->toBeNull();
});
