<?php

use App\Models\RiskAssessment;

it('shows the welcome page to guests', function () {
    $this->get(route('landing'))->assertOk();
});

it('redirects signed-in users from the landing page to the dashboard', function () {
    $this->actingAs(regularUser())
        ->get(route('landing'))
        ->assertRedirect(route('dashboard'));
});

it('shows the dashboard to a signed-in user', function () {
    $this->actingAs(regularUser())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Recent Project Assessments');
});

it('only lists the signed-in user\'s assessments', function () {
    $owner = regularUser(['name' => 'Owner User']);
    $other = regularUser(['name' => 'Other User']);

    makeAssessment($owner, makeProject($owner, ['name' => 'Owner Visible Project']));
    makeAssessment($other, makeProject($other, ['name' => 'Other Secret Project']));

    $this->actingAs($owner)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Owner Visible Project')
        ->assertDontSee('Other Secret Project');
});

it('shows the five most recent assessments', function () {
    $user = regularUser();

    foreach (range(1, 6) as $i) {
        makeAssessment($user, makeProject($user, ['name' => "Project Number {$i}"]), [
            'assessment_date' => '2025-0' . $i . '-01',
            'created_at' => now()->subMinutes(7 - $i),
            'updated_at' => now()->subMinutes(7 - $i),
        ]);
    }

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('Project Number 6')
        ->assertDontSee('Project Number 1');
});
