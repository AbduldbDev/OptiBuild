<?php

use App\Models\Project;
use App\Models\RiskAssessment;

it('shows the assessment form for an active project', function () {
    $user = regularUser();
    $project = makeProject($user);

    $this->actingAs($user)
        ->get(route('risk-assessment.create', $project->id))
        ->assertOk()
        ->assertSee('New Risk Assessment')
        ->assertSee($project->name);
});

it('refuses to start an assessment for an archived project', function () {
    $user = regularUser();
    $project = makeProject($user, ['archived_at' => now()]);

    $this->actingAs($user)
        ->get(route('risk-assessment.create', $project->id))
        ->assertRedirect(route('projects.show', $project->id))
        ->assertSessionHas('error');
});

it('stores a computed assessment for the project', function () {
    $user = regularUser();
    $project = makeProject($user);

    $response = $this->actingAs($user)
        ->post(route('risk-assessment.store', $project->id), assessmentPayload());

    $assessment = RiskAssessment::firstOrFail();

    $response->assertRedirect(route('risk-assessment.show', $assessment->id));

    expect($assessment->user_id)->toBe($user->id)
        ->and($assessment->project_id)->toBe($project->id)
        ->and($assessment->project_name)->toBe($project->name)
        ->and((float) $assessment->disruption_risk)->toBeGreaterThanOrEqual(0)
        ->and((float) $assessment->disruption_risk)->toBeLessThanOrEqual(100)
        ->and((float) $assessment->overall_risk)->toBeGreaterThanOrEqual(0)
        ->and((float) $assessment->overall_risk)->toBeLessThanOrEqual(100)
        ->and($assessment->overall_level)->toBeIn(['Very Low', 'Low', 'Moderate', 'High', 'Very High'])
        ->and($assessment->ai_status)->toBe('unavailable')
        ->and($assessment->privacy_consent_at)->not->toBeNull();

    $this->assertDatabaseHas('project_histories', [
        'project_id' => $project->id,
        'event' => 'assessed',
    ]);
});

it('validates the assessment payload', function () {
    $user = regularUser();
    $project = makeProject($user);

    $payload = assessmentPayload([
        'assessment_date' => '2023-12-31',
    ]);
    unset($payload['privacy_consent']);

    $this->actingAs($user)
        ->post(route('risk-assessment.store', $project->id), $payload)
        ->assertSessionHasErrors(['assessment_date', 'privacy_consent']);

    expect(RiskAssessment::count())->toBe(0);
});

it('refuses to store an assessment for an archived project', function () {
    $user = regularUser();
    $project = makeProject($user, ['archived_at' => now()]);

    $this->actingAs($user)
        ->post(route('risk-assessment.store', $project->id), assessmentPayload())
        ->assertRedirect(route('projects.show', $project->id))
        ->assertSessionHas('error');

    expect(RiskAssessment::count())->toBe(0);
});

it('shows a stored assessment result', function () {
    $user = regularUser();
    $project = makeProject($user, ['name' => 'Result Project']);
    $assessment = makeAssessment($user, $project);

    $this->actingAs($user)
        ->get(route('risk-assessment.show', $assessment->id))
        ->assertOk()
        ->assertSee('Result Project')
        ->assertSee('Overall Project Risk');
});

it('records the project outcome on close out', function () {
    $user = regularUser();
    $assessment = makeAssessment($user);

    $this->actingAs($user)
        ->patch(route('risk-assessment.close-out', $assessment->id), [
            'actual_delay_days' => 45,
            'actual_cost_overrun_percent' => 12.75,
        ])
        ->assertRedirect(route('risk-assessment.show', $assessment->id));

    $assessment->refresh();
    expect($assessment->actual_delay_days)->toBe(45)
        ->and((float) $assessment->actual_cost_overrun_percent)->toBe(12.75)
        ->and($assessment->closed_at)->not->toBeNull()
        ->and($assessment->isClosed())->toBeTrue();
});

it('validates the close out payload', function () {
    $user = regularUser();
    $assessment = makeAssessment($user);

    $this->actingAs($user)
        ->patch(route('risk-assessment.close-out', $assessment->id), [
            'actual_delay_days' => -5,
            'actual_cost_overrun_percent' => 'not-a-number',
        ])
        ->assertSessionHasErrors(['actual_delay_days', 'actual_cost_overrun_percent']);

    expect($assessment->fresh()->closed_at)->toBeNull();
});

it('soft deletes an assessment and records who deleted it', function () {
    $user = regularUser();
    $project = makeProject($user);
    $assessment = makeAssessment($user, $project);

    $this->actingAs($user)
        ->delete(route('risk-assessment.delete', $assessment->id))
        ->assertRedirect(route('projects.show', $project->id));

    $this->assertSoftDeleted('risk_assessments', ['id' => $assessment->id]);
    expect(RiskAssessment::withTrashed()->find($assessment->id)->deleted_by)->toBe($user->id);
});

it('restores a deleted assessment', function () {
    $user = regularUser();
    $assessment = makeAssessment($user);
    $assessment->delete();

    $this->actingAs($user)
        ->patch(route('risk-assessment.restore', $assessment->id))
        ->assertRedirect(route('risk-assessment.show', $assessment->id));

    $restored = RiskAssessment::find($assessment->id);
    expect($restored)->not->toBeNull()
        ->and($restored->deleted_by)->toBeNull();
});

it('can display a soft-deleted assessment', function () {
    $user = regularUser();
    $assessment = makeAssessment($user);
    $assessment->delete();

    $this->actingAs($user)
        ->get(route('risk-assessment.show', $assessment->id))
        ->assertOk();
});

it('requires authentication for every assessment endpoint', function () {
    $project = makeProject(regularUser());
    $assessment = makeAssessment(regularUser());

    $this->get(route('risk-assessment.create', $project->id))->assertRedirect('/login');
    $this->get(route('risk-assessment.show', $assessment->id))->assertRedirect('/login');
    $this->post(route('risk-assessment.store', $project->id), assessmentPayload())->assertRedirect('/login');
    $this->delete(route('risk-assessment.delete', $assessment->id))->assertRedirect('/login');
});

it('rejects an unknown project', function () {
    $this->actingAs(regularUser())
        ->get(route('risk-assessment.create', 999999))
        ->assertRedirect(route('projects.active'));
});
