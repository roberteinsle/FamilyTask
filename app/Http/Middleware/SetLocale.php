<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Order: signed-in user's language, then the language a guest chose (?lang= from
 * the landing page, kept in the session), then the browser language
 * (Accept-Language), then English.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys((array) config('familytask.locales'));
        $userLocale = $request->user()?->locale;

        $chosen = $request->query('lang');

        if (is_string($chosen) && in_array($chosen, $supported, true) && $request->hasSession()) {
            $request->session()->put('locale', $chosen);
        }

        $guestLocale = $request->hasSession() ? $request->session()->get('locale') : null;

        $locale = match (true) {
            in_array($userLocale, $supported, true) => $userLocale,
            in_array($guestLocale, $supported, true) => $guestLocale,
            default => $request->getPreferredLanguage($supported) ?? $supported[0],
        };

        app()->setLocale($locale);

        return $next($request);
    }
}
