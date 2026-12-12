<?php

it('takes the app name from the configuration', function () {
    config(['app.name' => 'Family Mustermann OS']);

    $this->get('/login')->assertOk()->assertSee('Family Mustermann OS')->assertDontSee('FamilyTask');
});

it('names the PWA FamilyOS', function () {
    $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);

    expect($manifest['name'])->toBe('FamilyOS')
        ->and($manifest['short_name'])->toBe('FamilyOS')
        ->and((string) file_get_contents(public_path('sw.js')))->not->toContain('FamilyTask');
});
