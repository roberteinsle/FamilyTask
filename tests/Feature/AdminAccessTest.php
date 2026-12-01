<?php

use App\Models\User;

it('sends guests from the admin area to the app sign-in', function () {
    $this->get('/admin')->assertRedirect('/login');
});

it('allows only admins into the admin area', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')->assertOk();
});

it('sends security headers', function () {
    $this->get('/login')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Security-Policy');
});
