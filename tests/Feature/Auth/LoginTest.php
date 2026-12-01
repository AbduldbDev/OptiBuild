<?php

use App\Mail\RegistrationOtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('shows the login page', function () {
    $this->get(route('ShowLogin'))->assertOk();
});

it('logs in a verified user and redirects to the dashboard', function () {
    $user = regularUser(['email' => 'engineer@example.com']);

    $this->post(route('login'), [
        'email' => 'engineer@example.com',
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials', function () {
    regularUser(['email' => 'engineer@example.com']);

    $this->from(route('ShowLogin'))
        ->post(route('login'), [
            'email' => 'engineer@example.com',
            'password' => 'not-the-password',
        ])
        ->assertRedirect(route('ShowLogin'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rejects a missing account', function () {
    $this->post(route('login'), [
        'email' => 'nobody@example.com',
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('redirects unverified users to otp verification and emails a code', function () {
    Mail::fake();

    $user = User::factory()->unverified()->create([
        'email' => 'pending@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->post(route('login'), [
        'email' => 'pending@example.com',
        'password' => 'password',
    ])->assertRedirect(route('showOtpVerifyForm', ['email' => 'pending@example.com']));

    $this->assertGuest();
    expect($user->fresh()->otp)->not->toBeNull();
    Mail::assertSent(RegistrationOtpMail::class);
});

it('does not resend an otp while an unexpired one exists', function () {
    Mail::fake();

    User::factory()->unverified()->create([
        'email' => 'pending@example.com',
        'password' => bcrypt('password'),
        'otp' => '123456',
        'otp_expires_at' => now()->addMinutes(2),
    ]);

    $this->post(route('login'), [
        'email' => 'pending@example.com',
        'password' => 'password',
    ])->assertRedirect(route('showOtpVerifyForm', ['email' => 'pending@example.com']));

    Mail::assertNothingSent();
});

it('logs the user out', function () {
    $user = regularUser();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect('/login');

    $this->assertGuest();
});
