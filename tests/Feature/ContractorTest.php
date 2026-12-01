<?php

use App\Models\Contractor;

function contractorPayload(array $overrides = []): array
{
    return array_merge([
        'business_name' => 'BuildRight Corporation',
        'description' => 'A general engineering contractor.',
        'contractor_classification' => 'General Engineering',
        'services_offered' => 'Roads, bridges and drainage.',
        'pcab_license_number' => 'PCAB-12345',
        'pcab_status' => 'active',
        'contact_person' => 'Juan Dela Cruz',
        'position' => 'Operations Manager',
        'contact_number' => '09171234567',
        'email' => 'ops@buildright.example',
        'website' => 'https://buildright.example',
        'province' => 'Laguna',
        'city' => 'Calamba City',
    ], $overrides);
}

it('shows the contractor directory to any signed-in user', function () {
    Contractor::create(contractorPayload(['business_name' => 'Visible Contractor']));

    $this->actingAs(regularUser())
        ->get(route('contractor.index'))
        ->assertOk()
        ->assertSee('Visible Contractor');
});

it('shows contractor details', function () {
    $contractor = Contractor::create(contractorPayload(['business_name' => 'Detail Contractor']));

    $this->actingAs(regularUser())
        ->get(route('contractor.show', $contractor->id))
        ->assertOk()
        ->assertSee('Detail Contractor');
});

it('lets an administrator create a contractor', function () {
    $this->actingAs(adminUser())
        ->post(route('contractor.store'), contractorPayload())
        ->assertRedirect(route('contractor.index'));

    $this->assertDatabaseHas('contractors', [
        'business_name' => 'BuildRight Corporation',
        'contractor_classification' => 'General Engineering',
    ]);
});

it('validates the contractor payload', function () {
    $this->actingAs(adminUser())
        ->post(route('contractor.store'), [
            'business_name' => '',
            'description' => '',
            'contractor_classification' => '',
            'services_offered' => '',
        ])
        ->assertSessionHasErrors([
            'business_name',
            'description',
            'contractor_classification',
            'services_offered',
        ]);

    expect(Contractor::count())->toBe(0);
});

it('rejects a duplicate PCAB licence number', function () {
    Contractor::create(contractorPayload(['pcab_license_number' => 'PCAB-99999']));

    $this->actingAs(adminUser())
        ->post(route('contractor.store'), contractorPayload(['pcab_license_number' => 'PCAB-99999']))
        ->assertSessionHasErrors('pcab_license_number');
});

it('lets an administrator update a contractor', function () {
    $contractor = Contractor::create(contractorPayload());

    $this->actingAs(adminUser())
        ->put(route('contractor.update', $contractor->id), contractorPayload([
            'business_name' => 'Renamed Contractor',
        ]))
        ->assertRedirect(route('contractor.index'));

    expect($contractor->fresh()->business_name)->toBe('Renamed Contractor');
});

it('lets an administrator delete a contractor', function () {
    $contractor = Contractor::create(contractorPayload());

    $this->actingAs(adminUser())
        ->delete(route('contractor.delete', $contractor->id))
        ->assertRedirect(route('contractor.index'));

    $this->assertDatabaseMissing('contractors', ['id' => $contractor->id]);
});

it('blocks regular users from changing contractors', function () {
    $contractor = Contractor::create(contractorPayload());

    $user = regularUser();

    $this->actingAs($user)->post(route('contractor.store'), contractorPayload())->assertForbidden();
    $this->actingAs($user)->put(route('contractor.update', $contractor->id), contractorPayload())->assertForbidden();
    $this->actingAs($user)->delete(route('contractor.delete', $contractor->id))->assertForbidden();
});

it('requires authentication for contractor pages', function () {
    $contractor = Contractor::create(contractorPayload());

    $this->get(route('contractor.index'))->assertRedirect('/login');
    $this->get(route('contractor.show', $contractor->id))->assertRedirect('/login');
    $this->post(route('contractor.store'), contractorPayload())->assertRedirect('/login');
});
