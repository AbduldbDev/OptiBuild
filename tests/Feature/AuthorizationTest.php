<?php

it('redirects guests from protected pages to the login page', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect('/login');
})->with([
    'dashboard',
    'weather',
    'analytics.index',
    'settings.profile',
    'contractor.index',
    'projects.active',
]);

it('allows a regular user into shared pages', function (string $routeName) {
    $this->actingAs(regularUser())
        ->get(route($routeName))
        ->assertOk();
})->with([
    'dashboard',
    'weather',
    'analytics.index',
    'settings.profile',
    'contractor.index',
    'projects.active',
    'projects.archived',
    'projects.deleted',
]);

it('blocks regular users from administrator pages', function (string $routeName) {
    $this->actingAs(regularUser())
        ->get(route($routeName))
        ->assertForbidden();
})->with([
    'settings',
    'users.index',
    'users.create',
    'contractor.create',
    'risk-settings.edit',
    'risk-settings.weights.edit',
    'risk-recommendations.index',
    'risk-recommendations.create',
    'risk-levels.index',
    'risk-levels.create',
    'risk-caps.index',
]);

it('allows administrators into administrator pages', function (string $routeName) {
    $this->actingAs(adminUser())
        ->get(route($routeName))
        ->assertOk();
})->with([
    'settings',
    'users.index',
    'users.create',
    'contractor.create',
    'risk-settings.edit',
    'risk-settings.weights.edit',
    'risk-recommendations.index',
    'risk-recommendations.create',
    'risk-levels.index',
    'risk-levels.create',
    'risk-caps.index',
]);
