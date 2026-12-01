<?php

namespace App\Support;

/**
 * Guards ?next= and intended URLs against open redirects: only internal
 * paths ("/something") are allowed, never "//host", "/\host" or absolute URLs.
 */
final class SafeRedirect
{
    public static function internalPath(mixed $target): ?string
    {
        if (! is_string($target) || $target === '' || strlen($target) > 2000) {
            return null;
        }

        if (! str_starts_with($target, '/') || str_starts_with($target, '//') || str_contains($target, '\\')) {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $target) === 1) {
            return null;
        }

        $parts = parse_url($target);

        if ($parts === false || isset($parts['scheme']) || isset($parts['host'])) {
            return null;
        }

        return $target;
    }

    /**
     * Accepts an absolute URL on our own host (as Laravel stores url.intended)
     * and returns its internal path, or null.
     */
    public static function fromIntendedUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $parts = parse_url($url);

        if ($parts === false) {
            return null;
        }

        if (isset($parts['host']) && $parts['host'] !== $appHost && $parts['host'] !== request()->getHost()) {
            return null;
        }

        $path = ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');

        return self::internalPath($path);
    }
}
