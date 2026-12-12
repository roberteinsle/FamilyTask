<?php

/**
 * Every UI text goes through __() with English as the key. de/fr/es must
 * translate the same keys, and every literal key used in the code must be
 * translated, so no language silently falls back to English.
 */
const TRANSLATED_LOCALES = ['de', 'fr', 'es'];

/** @return array<string, string> */
function translations(string $locale): array
{
    return json_decode((string) file_get_contents(dirname(__DIR__, 2)."/lang/{$locale}.json"), true, flags: JSON_THROW_ON_ERROR);
}

/** @return list<string> Literal keys of __('…') and trans_choice('…') in app/ and resources/views. */
function usedTranslationKeys(): array
{
    $root = dirname(__DIR__, 2);
    $keys = [];
    foreach (['app', 'resources/views'] as $dir) {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$root}/{$dir}", FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.php')) {
                continue;
            }
            preg_match_all("/(?<![\\w>])(?:__|trans_choice)\\(\\s*'((?:\\\\.|[^'\\\\])*)'/", (string) file_get_contents($file->getPathname()), $matches);
            foreach ($matches[1] as $key) {
                $keys[] = str_replace(["\\'", '\\\\'], ["'", '\\'], $key);
            }
        }
    }

    // Keys of Laravel's PHP language files (validation.required …) live in lang/<locale>/*.php.
    return array_values(array_unique(array_filter($keys, fn (string $key) => ! preg_match('/^[a-z_]+\.[a-z_.]+$/', $key))));
}

it('translates the same keys in every language', function () {
    $reference = array_keys(translations('de'));
    sort($reference);

    foreach (TRANSLATED_LOCALES as $locale) {
        $keys = array_keys(translations($locale));
        sort($keys);
        expect($keys)->toBe($reference, "lang/{$locale}.json differs from lang/de.json");
    }
});

it('translates every key used in the code', function () {
    $used = usedTranslationKeys();
    expect($used)->not->toBeEmpty();

    foreach (TRANSLATED_LOCALES as $locale) {
        $missing = array_values(array_diff($used, array_keys(translations($locale))));
        expect($missing)->toBe([], "Missing in lang/{$locale}.json");
    }
});

it('never hard-codes the app name in translations', function () {
    foreach (TRANSLATED_LOCALES as $locale) {
        foreach (translations($locale) as $key => $value) {
            expect($key.$value)->not->toContain('FamilyTask')->not->toContain('FamilyOS');
        }
    }
});
