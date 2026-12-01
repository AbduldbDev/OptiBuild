<?php

use App\Mail\NewAccountPassword;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

function managedUserPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'New Administrator',
        'email' => 'new.admin@example.com',
        'user_type' => 'admin',
        'functional_role' => 'Municipal Engineering Office (LGU)',
        'designation' => 'Municipal Planning Officer',
    ], $overrides);
}

it('lists all users for an administrator', function () {
    regularUser(['name' => 'Listed Regular User']);

    $this->actingAs(adminUser())
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Listed Regular User');
});

it('creates an account and emails a generated password', function () {
    Mail::fake();

    $this->actingAs(adminUser())
        ->post(route('users.store'), managedUserPayload())
        ->assertRedirect(route('users.index'));

    $user = User::where('email', 'new.admin@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->user_type)->toBe('admin')
        ->and($user->functional_role)->toBe('Municipal Engineering Office (LGU)')
        ->and($user->password)->not->toBeEmpty();

    Mail::assertSent(NewAccountPassword::class);
});

it('validates a new account payload', function () {
    $this->actingAs(adminUser())
        ->post(route('users.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'user_type' => 'superuser',
            'functional_role' => 'Nope',
            'designation' => 'Nope',
        ])
        ->assertSessionHasErrors([
            'name',
            'email',
            'user_type',
            'functional_role',
            'designation',
        ]);
});

it('rejects a duplicate account email', function () {
    regularUser(['email' => 'taken@example.com']);

    $this->actingAs(adminUser())
        ->post(route('users.store'), managedUserPayload(['email' => 'taken@example.com']))
        ->assertSessionHasErrors('email');
});

it('updates an account', function () {
    $user = regularUser();

    $this->actingAs(adminUser())
        ->put(route('users.update', $user->id), managedUserPayload([
            'name' => 'Updated Name',
            'user_type' => 'user',
            'email' => $user->email,
        ]))
        ->assertRedirect(route('users.index'));

    $user->refresh();
    expect($user->name)->toBe('Updated Name')
        ->and($user->user_type)->toBe('user');
});

it('deletes an account', function () {
    $user = regularUser();

    $this->actingAs(adminUser())
        ->delete(route('users.delete', $user->id))
        ->assertRedirect(route('users.index'));

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

it('shows the edit form for an account', function () {
    $user = regularUser();

    $this->actingAs(adminUser())
        ->get(route('users.edit', $user->id))
        ->assertOk()
        ->assertSee($user->name);
});

it('blocks regular users from user management actions', function () {
    $user = regularUser();
    $victim = regularUser();

    $this->actingAs($user)->post(route('users.store'), managedUserPayload(['email' => 'x@example.com']))->assertForbidden();
    $this->actingAs($user)->put(route('users.update', $victim->id), managedUserPayload(['email' => $victim->email]))->assertForbidden();
    $this->actingAs($user)->delete(route('users.delete', $victim->id))->assertForbidden();
});
