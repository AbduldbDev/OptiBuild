<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('shows the forgot password page', function () {
    $this->get(route('ShowForgotPassword'))->assertOk();
});

it('sends a reset link to an existing account', function () {
    Notification::fake();

    $user = regularUser(['email' => 'reset@example.com']);

    $this->from(route('ShowForgotPassword'))
        ->post(route('password.email'), ['email' => 'reset@example.com'])
        ->assertRedirect(route('ShowForgotPassword'))
        ->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('does not reveal that an email is unknown', function () {
    Notification::fake();

    $this->from(route('ShowForgotPassword'))
        ->post(route('password.email'), ['email' => 'missing@example.com'])
        ->assertSessionHasErrors('email');

    Notification::assertNothingSent();
});

it('shows the reset password form with the token', function () {
    $this->get(route('password.reset', ['token' => 'abc', 'email' => 'reset@example.com']))
        ->assertOk();
});

it('resets the password with a valid token', function () {
    $user = regularUser(['email' => 'reset@example.com']);
    $token = Password::broker()->createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => 'reset@example.com',
        'password' => 'brand-new-password',
        'password_confirmation' => 'brand-new-password',
    ])->assertRedirect(route('login'));

    expect(Hash::check('brand-new-password', $user->fresh()->password))->toBeTrue();
});

it('rejects an invalid reset token', function () {
    regularUser(['email' => 'reset@example.com']);

    $this->from(route('password.reset', ['token' => 'wrong', 'email' => 'reset@example.com']))
        ->post(route('password.update'), [
            'token' => 'wrong',
            'email' => 'reset@example.com',
            'password' => 'brand-new-password',
            'password_confirmation' => 'brand-new-password',
        ])
        ->assertSessionHasErrors('email');
});

it('validates the reset password form', function () {
    $this->post(route('password.update'), [
        'token' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['token', 'email', 'password']);
});
