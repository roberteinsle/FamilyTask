<?php

return [

    /*
    | Supported UI languages. The first entry is the default and the fallback
    | for browser language detection.
    */
    'locales' => [
        'en' => 'English',
        'de' => 'Deutsch',
        'fr' => 'Français',
        'es' => 'Español',
    ],

    /*
    | First admin account (Filament under /admin). Never hard-coded.
    */
    'admin_email' => env('ADMIN_EMAIL'),

    /*
    | Public registration. When off, only the admin and invited people can
    | create an account.
    */
    'registration_open' => (bool) env('REGISTRATION_OPEN', false),

    /*
    | Magic links: lifetime in minutes (standard: at most 15).
    */
    'magic_link_ttl' => 15,

    /*
    | Invitation links into a family: lifetime in days.
    */
    'invitation_ttl_days' => 7,

    /*
    | Use CF-Connecting-IP as the visitor IP. Only turn on when the origin is
    | reachable through Cloudflare alone.
    */
    'trust_cloudflare' => (bool) env('TRUST_CLOUDFLARE', false),

];
