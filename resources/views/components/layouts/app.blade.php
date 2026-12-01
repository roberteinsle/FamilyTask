@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
    <meta name="mobile-web-app-capable" content="yes">
    @auth
        @if (\App\Services\Push\WebPushSender::configured())
            <meta name="vapid-public-key" content="{{ config('familytask.push.public_key') }}">
        @endif
    @endauth
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh">
    <header class="border-b border-line bg-surface">
        <div class="mx-auto flex max-w-2xl items-center justify-between px-4 py-3">
            <a href="{{ auth()->check() ? route('home') : route('login') }}" class="flex items-center gap-2 font-semibold text-brand">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v10h14V10"/><path d="m9 15 2 2 4-4"/></svg>
                {{ config('app.name') }}
            </a>
            @auth
                <nav class="flex items-center gap-4 text-sm">
                    <a href="{{ route('family.show') }}" class="text-muted hover:text-ink">{{ __('Family') }}</a>
                    <form method="POST" action="{{ route('logout') }}" data-logout>
                        @csrf
                        <button type="submit" class="text-muted hover:text-ink">{{ __('Sign out') }}</button>
                    </form>
                </nav>
            @endauth
        </div>
    </header>

    <main class="mx-auto flex max-w-2xl flex-col gap-6 px-4 pb-16 pt-6">
        {{ $slot }}
    </main>
</body>
</html>
