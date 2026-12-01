<?php

use App\Models\RiskAssessment;
use App\Models\RiskLevel;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Support\Facades\Auth;

function analyticsPayload(User $user, array $filters = []): array
{
    Auth::login($user);

    return app(AnalyticsService::class)->payload($user, $filters);
}

it('scopes analytics to the signed-in user', function () {
    $user = regularUser();
    $other = regularUser();

    makeAssessment($user, makeProject($user, ['name' => 'Mine']));
    makeAssessment($other, makeProject($other, ['name' => 'Theirs']));

    $data = analyticsPayload($user);

    expect($data['scope'])->toBe('user')
        ->and($data['total'])->toBe(1)
        ->and($data['stats']['users'])->toBeNull()
        ->and($data['recent'])->toHaveCount(1);
});

it('gives administrators system-wide analytics', function () {
    $admin = adminUser();
    $user = regularUser();

    makeAssessment($user, makeProject($user));
    makeAssessment($admin, makeProject($admin));

    $data = analyticsPayload($admin);

    expect($data['scope'])->toBe('admin')
        ->and($data['total'])->toBe(2)
        ->and($data['stats']['users'])->toBe(User::count())
        ->and($data['charts'])->toHaveKey('by-users');
});

it('does not expose the user breakdown to regular users', function () {
    $user = regularUser();
    makeAssessment($user);

    $data = analyticsPayload($user);

    expect($data['charts'])->not->toHaveKey('by-users');
});

it('filters by project type', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['project_type' => 'road']);
    makeAssessment($user, makeProject($user), ['project_type' => 'bridge']);

    $data = analyticsPayload($user, ['project_type' => 'road']);

    expect($data['total'])->toBe(1)
        ->and($data['recent']->first()->project_type)->toBe('road');
});

it('filters by location', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['project_location' => 'Calamba City']);
    makeAssessment($user, makeProject($user), ['project_location' => 'Bay']);

    $data = analyticsPayload($user, ['location' => 'Bay']);

    expect($data['total'])->toBe(1)
        ->and($data['recent']->first()->project_location)->toBe('Bay');
});

it('filters by risk level', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['overall_level' => 'Low']);
    makeAssessment($user, makeProject($user), ['overall_level' => 'High']);

    $data = analyticsPayload($user, ['risk_level' => 'High']);

    expect($data['total'])->toBe(1)
        ->and($data['recent']->first()->overall_level)->toBe('High');
});

it('filters by a custom date range', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['assessment_date' => '2025-03-15']);
    makeAssessment($user, makeProject($user), ['assessment_date' => '2025-08-15']);

    $data = analyticsPayload($user, [
        'range' => 'custom',
        'start_date' => '2025-01-01',
        'end_date' => '2025-06-30',
    ]);

    expect($data['total'])->toBe(1)
        ->and($data['period']['label'])->toBe('Jan 1, 2025 – Jun 30, 2025');
});

it('presets the period shortcuts', function () {
    $user = regularUser();

    $today = analyticsPayload($user, ['range' => 'today']);
    expect($today['period']['label'])->toBe('Today');

    $year = analyticsPayload($user, ['range' => 'year']);
    expect($year['period']['from'])->toBe(now()->startOfYear()->toDateString())
        ->and($year['period']['to'])->toBe(now()->endOfYear()->toDateString());
});

it('returns a clean empty payload when there is no data', function () {
    $user = regularUser();

    $data = analyticsPayload($user);

    expect($data['empty'])->toBeTrue()
        ->and($data['total'])->toBe(0)
        ->and($data['charts'])->toBeEmpty()
        ->and($data['stats']['last_at'])->toBeNull()
        ->and($data['recent'])->toBeEmpty();
});

it('builds every chart for a populated dashboard', function () {
    $user = regularUser();

    makeAssessment($user, makeProject($user), [
        'project_type' => 'road',
        'project_location' => 'Calamba City',
        'assessment_date' => '2025-01-15',
        'overall_level' => 'High',
    ]);
    makeAssessment($user, makeProject($user), [
        'project_type' => 'bridge',
        'project_location' => 'Bay',
        'assessment_date' => '2025-03-15',
        'overall_level' => 'Low',
    ]);

    $data = analyticsPayload($user);

    expect($data['charts'])->toHaveKeys([
        'overall-distribution',
        'disruption-distribution',
        'cost-distribution',
        'activity',
        'trend-scores',
        'disruption-factors',
        'cost-factors',
        'top-projects',
        'by-type',
        'by-location',
    ]);

    $activity = $data['charts']['activity'];
    expect(array_sum($activity['series'][0]['data']))->toEqual(2)
        ->and($activity['labels'][0])->toBe('Jan 25')
        ->and($data['charts']['overall-distribution']['series'])->toContain(1)
        ->and($data['charts']['overall-distribution']['labels'])->toContain('High')
        ->and($data['charts']['overall-distribution']['labels'])->toContain('Low');
});

it('counts elevated-risk assessments from the configured levels', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['overall_level' => 'High']);
    makeAssessment($user, makeProject($user), ['overall_level' => 'Low']);
    makeAssessment($user, makeProject($user), ['overall_level' => 'Very High']);

    $data = analyticsPayload($user);

    expect($data['elevatedLabels'])->toBe(['High', 'Very High'])
        ->and($data['stats']['elevated'])->toBe(2);
});

it('counts projects with disruption and cost risks', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), [
        'disruption_level' => 'High',
        'cost_overrun_level' => 'Very High',
    ]);

    $data = analyticsPayload($user);

    expect($data['stats']['disruption_projects'])->toBe(1)
        ->and($data['stats']['cost_projects'])->toBe(1);
});

it('renders the analytics page for a regular user', function () {
    $user = regularUser();
    makeAssessment($user);

    $this->actingAs($user)
        ->get(route('analytics.index'))
        ->assertOk()
        ->assertSee('Analytics')
        ->assertSee('Recent Assessments');
});

it('rejects an invalid custom date range', function () {
    $this->actingAs(regularUser())
        ->get(route('analytics.index', [
            'range' => 'custom',
            'start_date' => '2025-06-01',
            'end_date' => '2025-05-01',
        ]))
        ->assertSessionHasErrors('end_date');
});

it('rejects an unknown filter value', function () {
    $this->actingAs(regularUser())
        ->get(route('analytics.index', ['project_type' => 'spaceship']))
        ->assertSessionHasErrors('project_type');
});

it('does not fabricate month buckets without assessments', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['assessment_date' => '2025-01-15']);

    $data = analyticsPayload($user);
    $activity = $data['charts']['activity'];
    $series = $activity['series'][0]['data'];

    expect(count($activity['labels']))->toBe(count($series))
        ->and($series[0])->toEqual(1)
        ->and($series[1])->toEqual(0);
});

it('uses the levels table for the risk filter options', function () {
    RiskLevel::query()->delete();
    RiskLevel::create([
        'label' => 'Calm',
        'max_score' => 50,
        'color' => 'sky',
        'interpretation' => 'Calm.',
        'summary' => 'Calm.',
    ]);
    RiskLevel::create([
        'label' => 'Stormy',
        'max_score' => 100,
        'color' => 'red',
        'interpretation' => 'Stormy.',
        'summary' => 'Stormy.',
    ]);

    $data = analyticsPayload(regularUser());

    expect($data['options']['levels'])->toBe(['Calm', 'Stormy'])
        ->and($data['elevatedLabels'])->toBe(['Calm', 'Stormy']);
});

it('rounds the aggregate scores to one decimal', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), [
        'disruption_risk' => 10.04,
        'cost_overrun_risk' => 20.06,
        'overall_risk' => 30.09,
    ]);

    $data = analyticsPayload($user);

    expect($data['stats']['avg_disruption'])->toBe(10.0)
        ->and($data['stats']['avg_cost'])->toBe(20.1)
        ->and($data['stats']['avg_overall'])->toBe(30.1);
});

it('reports the latest assessment date', function () {
    $user = regularUser();
    makeAssessment($user, makeProject($user), ['assessment_date' => '2025-02-01']);
    makeAssessment($user, makeProject($user), ['assessment_date' => '2025-04-01']);

    $data = analyticsPayload($user);

    expect($data['stats']['last_at'])->toBe('Apr 01, 2025');
});

it('counts all assessment rows for the all-time stat', function () {
    $user = regularUser();
    makeAssessment($user);
    makeAssessment($user);

    $data = analyticsPayload($user, ['range' => 'today']);

    expect($data['stats']['all_time'])->toBe(2);
});
