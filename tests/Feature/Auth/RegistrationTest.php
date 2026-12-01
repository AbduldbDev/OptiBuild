<?php

use App\Mail\RegistrationOtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('shows the registration page', function () {
    $this->get(route('ShowRegister'))->assertOk();
});

it('registers a new unverified user and sends an otp', function () {
    Mail::fake();

    $payload = [
        'name' => 'Maria Santos',
        'email' => 'maria@example.com',
        'functional_role' => 'Project Stakeholder',
        'designation' => 'Civil Engineer',
        'password' => 'strong-password',
        'password_confirmation' => 'strong-password',
        'consent' => '1',
    ];

    $this->post(route('register'), $payload)
        ->assertRedirect(route('showOtpVerifyForm', ['email' => 'maria@example.com']));

    $this->assertGuest();

    $user = User::where('email', 'maria@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->user_type)->toBe('user')
        ->and($user->is_verified)->toBeFalse()
        ->and($user->otp)->not->toBeNull();

    Mail::assertSent(RegistrationOtpMail::class);
});

it('validates the registration form', function () {
    $this->post(route('register'), [
        'name' => '',
        'email' => 'not-an-email',
        'functional_role' => 'Nope',
        'designation' => 'Nope',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors([
        'name',
        'email',
        'functional_role',
        'designation',
        'password',
        'consent',
    ]);

    expect(User::count())->toBe(0);
});

it('rejects a duplicate email', function () {
    regularUser(['email' => 'taken@example.com']);

    $this->post(route('register'), [
        'name' => 'Maria Santos',
        'email' => 'taken@example.com',
        'functional_role' => 'Project Stakeholder',
        'designation' => 'Civil Engineer',
        'password' => 'strong-password',
        'password_confirmation' => 'strong-password',
        'consent' => '1',
    ])->assertSessionHasErrors('email');
});

it('verifies the otp, marks the account verified and signs the user in', function () {
    $user = User::factory()->unverified()->create([
        'email' => 'verify@example.com',
        'otp' => '123456',
        'otp_expires_at' => now()->addMinutes(3),
    ]);

    $this->post(route('verifyOtp'), [
        'email' => 'verify@example.com',
        'otp' => '123456',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user->fresh());

    $user->refresh();
    expect($user->is_verified)->toBeTrue()
        ->and($user->otp)->toBeNull()
        ->and($user->email_verified_at)->not->toBeNull();
});

it('rejects an incorrect otp', function () {
    User::factory()->unverified()->create([
        'email' => 'verify@example.com',
        'otp' => '123456',
        'otp_expires_at' => now()->addMinutes(3),
    ]);

    $this->from(route('showOtpVerifyForm', ['email' => 'verify@example.com']))
        ->post(route('verifyOtp'), [
            'email' => 'verify@example.com',
            'otp' => '000000',
        ])
        ->assertSessionHasErrors('otp');

    $this->assertGuest();
});

it('rejects an expired otp', function () {
    User::factory()->unverified()->create([
        'email' => 'verify@example.com',
        'otp' => '123456',
        'otp_expires_at' => now()->subMinute(),
    ]);

    $this->post(route('verifyOtp'), [
        'email' => 'verify@example.com',
        'otp' => '123456',
    ])->assertSessionHasErrors('otp');

    $this->assertGuest();
});

it('resends the otp to an unverified account', function () {
    Mail::fake();

    $user = User::factory()->unverified()->create([
        'email' => 'resend@example.com',
        'otp' => null,
        'otp_expires_at' => null,
    ]);

    $this->from(route('showOtpVerifyForm', ['email' => 'resend@example.com']))
        ->post(route('resendOtp'), ['email' => 'resend@example.com'])
        ->assertSessionHas('status');

    expect($user->fresh()->otp)->not->toBeNull();
    Mail::assertSent(RegistrationOtpMail::class);
});

it('does not resend an otp to an already verified account', function () {
    Mail::fake();

    regularUser(['email' => 'verified@example.com']);

    $this->post(route('resendOtp'), ['email' => 'verified@example.com'])
        ->assertSessionHas('status');

    Mail::assertNothingSent();
});
