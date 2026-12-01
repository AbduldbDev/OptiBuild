<?php

use Illuminate\Support\Facades\Hash;

it('shows the weather page', function () {
    $this->actingAs(regularUser())
        ->get(route('weather'))
        ->assertOk()
        ->assertSee('Weather');
});

it('requires authentication for weather and profile pages', function () {
    $this->get(route('weather'))->assertRedirect('/login');
    $this->get(route('settings.profile'))->assertRedirect('/login');
});

it('shows the profile page', function () {
    $user = regularUser(['name' => 'Profile Person']);

    $this->actingAs($user)
        ->get(route('settings.profile'))
        ->assertOk()
        ->assertSee('Profile Settings')
        ->assertSee('Profile Person');
});

it('changes the password when the current password is correct', function () {
    $user = regularUser();

    $this->actingAs($user)
        ->put(route('settings.update-password'), [
            'current_password' => 'password',
            'password' => 'a-new-strong-password',
            'password_confirmation' => 'a-new-strong-password',
        ])
        ->assertSessionHas('success');

    expect(Hash::check('a-new-strong-password', $user->fresh()->password))->toBeTrue();
});

it('rejects a wrong current password', function () {
    $user = regularUser();

    $this->actingAs($user)
        ->from(route('settings.profile'))
        ->put(route('settings.update-password'), [
            'current_password' => 'wrong-password',
            'password' => 'a-new-strong-password',
            'password_confirmation' => 'a-new-strong-password',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('rejects a password confirmation mismatch', function () {
    $user = regularUser();

    $this->actingAs($user)
        ->put(route('settings.update-password'), [
            'current_password' => 'password',
            'password' => 'a-new-strong-password',
            'password_confirmation' => 'something-else',
        ])
        ->assertSessionHasErrors('password');
});
