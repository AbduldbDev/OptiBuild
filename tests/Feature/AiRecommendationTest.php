<?php

use App\Services\AiRecommendationService;
use Illuminate\Support\Facades\Http;

it('marks ai feedback as unavailable when disabled', function () {
    $assessment = makeAssessment(regularUser());

    app(AiRecommendationService::class)->generateFor($assessment);

    expect($assessment->fresh()->ai_status)->toBe('unavailable');
});

it('marks ai feedback as unavailable when the api key is missing', function () {
    config([
        'risk.ai.enabled' => true,
        'risk.ai.providers.gemini.key' => null,
    ]);
    $assessment = makeAssessment(regularUser());

    app(AiRecommendationService::class)->generateFor($assessment);

    expect($assessment->fresh()->ai_status)->toBe('unavailable');
});

it('stores parsed ai feedback on success', function () {
    config([
        'risk.ai.enabled' => true,
        'risk.ai.providers.gemini.key' => 'test-key',
    ]);

    Http::fake([
        '*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [[
                        'text' => json_encode([
                            'summary' => 'Material prices are driving the cost risk.',
                            'key_drivers' => ['Steel prices', 'Schedule slippage'],
                            'additional_actions' => ['Negotiate bulk pricing.'],
                            'watch_items' => ['Cement supply'],
                        ]),
                    ]],
                ],
            ]],
        ]),
    ]);

    $assessment = makeAssessment(regularUser());

    app(AiRecommendationService::class)->generateFor($assessment);

    $assessment->refresh();

    expect($assessment->ai_status)->toBe('completed')
        ->and($assessment->ai_feedback['summary'])->toBe('Material prices are driving the cost risk.')
        ->and($assessment->ai_feedback['key_drivers'])->toContain('Steel prices')
        ->and($assessment->ai_model)->toContain('Gemini')
        ->and($assessment->ai_generated_at)->not->toBeNull();
});

it('marks ai feedback as failed when the provider errors', function () {
    config([
        'risk.ai.enabled' => true,
        'risk.ai.providers.gemini.key' => 'test-key',
    ]);

    Http::fake([
        '*' => Http::response(['error' => 'boom'], 500),
    ]);

    $assessment = makeAssessment(regularUser());

    app(AiRecommendationService::class)->generateFor($assessment);

    expect($assessment->fresh()->ai_status)->toBe('failed')
        ->and($assessment->fresh()->ai_feedback)->toBeNull();
});

it('never changes the scores or recommendations', function () {
    config([
        'risk.ai.enabled' => true,
        'risk.ai.providers.gemini.key' => 'test-key',
    ]);

    Http::fake([
        '*' => Http::response([
            'candidates' => [[
                'content' => ['parts' => [['text' => json_encode([
                    'summary' => 'A summary.',
                    'key_drivers' => [],
                    'additional_actions' => [],
                    'watch_items' => [],
                ])]]],
            ]],
        ]),
    ]);

    $assessment = makeAssessment(regularUser());
    $before = [
        $assessment->overall_risk,
        $assessment->overall_level,
        $assessment->recommendations,
    ];

    app(AiRecommendationService::class)->generateFor($assessment);

    $after = $assessment->fresh();
    expect([$after->overall_risk, $after->overall_level, $after->recommendations])->toBe($before);
});
