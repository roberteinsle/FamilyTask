<?php

use App\Models\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->withoutDefer();
    Mail::fake();
    config(['familytask.registration_open' => true]);
    User::factory()->create(['email' => 'admin@example.com', 'is_admin' => true]);
});

$payloads = [
    "' OR '1'='1",
    "' OR 1=1 --",
    "admin'--",
    "'; DROP TABLE users; --",
    '" OR ""="',
    "1' UNION SELECT NULL--",
    "admin@example.com' OR '1'='1",
    "admin@example.com'--",
];

it('rejects SQL injection payloads in the email field', function (string $payload) {
    foreach ([$payload, rawurlencode($payload)] as $value) {
        $response = $this->post('/login', ['email' => $value]);

        expect($response->status())->toBeLessThan(500);
        expect($response->getContent())
            ->not->toContain('SQLSTATE')
            ->not->toContain('syntax error')
            ->not->toContain('pgsql');
    }

    $this->assertGuest();
    Mail::assertNothingSent();
    expect(User::count())->toBe(1);
})->with($payloads);

it('rejects SQL injection payloads in the token', function (string $payload) {
    foreach (['/login/', '/invite/'] as $prefix) {
        foreach (['get', 'post'] as $method) {
            $response = $this->{$method}($prefix.rawurlencode($payload));

            $response->assertNotFound();
            expect($response->getContent())->not->toContain('SQLSTATE');
        }
    }

    $this->assertGuest();
})->with($payloads);

it('rejects SQL injection payloads in UUID route parameters', function (string $payload) {
    $this->actingAs(parentUser());

    $this->deleteJson('/api/members/'.rawurlencode($payload))->assertNotFound();
    $this->patchJson('/api/members/'.rawurlencode($payload), ['name' => 'X'])->assertNotFound();
})->with($payloads);
