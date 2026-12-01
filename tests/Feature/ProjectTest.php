<?php

use App\Models\Project;

it('lists only the signed-in user\'s active projects', function () {
    $user = regularUser();
    $other = regularUser();

    makeProject($user, ['name' => 'My Active Project']);
    makeProject($user, ['name' => 'My Archived Project', 'archived_at' => now()]);
    makeProject($user, ['name' => 'My Deleted Project'])->delete();
    makeProject($other, ['name' => 'Someone Else Project']);

    $this->actingAs($user)
        ->get(route('projects.active'))
        ->assertOk()
        ->assertSee('My Active Project')
        ->assertDontSee('My Archived Project')
        ->assertDontSee('My Deleted Project')
        ->assertDontSee('Someone Else Project');
});

it('lists archived and deleted projects in their own tabs', function () {
    $user = regularUser();
    makeProject($user, ['name' => 'Archived Tab Project', 'archived_at' => now()]);
    makeProject($user, ['name' => 'Deleted Tab Project'])->delete();

    $this->actingAs($user)->get(route('projects.archived'))->assertSee('Archived Tab Project');
    $this->actingAs($user)->get(route('projects.deleted'))->assertSee('Deleted Tab Project');
});

it('creates a project and records a history entry', function () {
    $user = regularUser();

    $response = $this->actingAs($user)->post(route('projects.store'), projectPayload());

    $project = Project::firstOrFail();

    $response->assertRedirect(route('projects.show', $project->id));
    expect($project->user_id)->toBe($user->id)
        ->and($project->name)->toBe('Laguna Road Rehabilitation');

    $this->assertDatabaseHas('project_histories', [
        'project_id' => $project->id,
        'event' => 'created',
    ]);
});

it('validates the project payload', function () {
    $user = regularUser();

    $this->actingAs($user)->post(route('projects.store'), [
        'name' => '',
        'project_type' => 'spaceship',
        'location' => 'Manila',
        'contractor' => '',
        'project_manager' => '',
        'start_date' => '2020-01-01',
        'target_completion_date' => '2019-01-01',
        'total_budget' => 0,
        'status' => 'unknown',
    ])->assertSessionHasErrors([
        'name',
        'project_type',
        'location',
        'contractor',
        'project_manager',
        'start_date',
        'target_completion_date',
        'total_budget',
        'status',
    ]);

    expect(Project::count())->toBe(0);
});

it('shows a project with its assessments and history', function () {
    $user = regularUser();
    $project = makeProject($user, ['name' => 'Shown Project']);
    makeAssessment($user, $project);

    $this->actingAs($user)
        ->get(route('projects.show', $project->id))
        ->assertOk()
        ->assertSee('Shown Project');
});

it('updates a project and logs the changed fields', function () {
    $user = regularUser();
    $project = makeProject($user);

    $this->actingAs($user)
        ->put(route('projects.update', $project->id), projectPayload([
            'name' => 'Renamed Project',
            'status' => 'on_hold',
        ]))
        ->assertRedirect(route('projects.show', $project->id));

    $project->refresh();
    expect($project->name)->toBe('Renamed Project')
        ->and($project->status)->toBe('on_hold');

    $history = $project->histories()->where('event', 'updated')->first();
    expect($history)->not->toBeNull()
        ->and($history->changes)->toHaveKeys(['name', 'status']);
});

it('blocks editing an archived project', function () {
    $user = regularUser();
    $project = makeProject($user, ['name' => 'Locked Project', 'archived_at' => now()]);

    $this->actingAs($user)
        ->put(route('projects.update', $project->id), projectPayload(['name' => 'Should Not Change']))
        ->assertRedirect(route('projects.show', $project->id))
        ->assertSessionHas('error');

    expect($project->fresh()->name)->toBe('Locked Project');
});

it('archives and unarchives a project', function () {
    $user = regularUser();
    $project = makeProject($user);

    $this->actingAs($user)
        ->patch(route('projects.archive', $project->id), ['archive_reason' => 'Funding paused'])
        ->assertRedirect(route('projects.show', $project->id));

    $project->refresh();
    expect($project->archived_at)->not->toBeNull()
        ->and($project->archive_reason)->toBe('Funding paused');

    $this->assertDatabaseHas('project_histories', [
        'project_id' => $project->id,
        'event' => 'archived',
    ]);

    $this->actingAs($user)
        ->patch(route('projects.unarchive', $project->id))
        ->assertRedirect(route('projects.show', $project->id));

    expect($project->fresh()->archived_at)->toBeNull();
});

it('soft deletes and restores a project', function () {
    $user = regularUser();
    $project = makeProject($user);

    $this->actingAs($user)
        ->delete(route('projects.destroy', $project->id))
        ->assertRedirect(route('projects.active', ['view' => 'trashed']));

    $this->assertSoftDeleted('projects', ['id' => $project->id]);
    expect(Project::find($project->id))->toBeNull();
    expect(Project::withTrashed()->find($project->id)->deleted_by)->toBe($user->id);

    $this->actingAs($user)
        ->patch(route('projects.restore', $project->id))
        ->assertRedirect(route('projects.show', $project->id));

    $restored = Project::find($project->id);
    expect($restored)->not->toBeNull()
        ->and($restored->deleted_by)->toBeNull();
});

it('prevents opening the create form for guests', function () {
    $this->get(route('projects.create'))->assertRedirect('/login');
});
