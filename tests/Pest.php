<?php

use App\Mail\InvitationMail;
use App\Mail\MagicLinkMail;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/** Returns the URL of the single magic link mail sent so far. */
function sentMagicLinkUrl(): string
{
    $url = null;
    Mail::assertSent(MagicLinkMail::class, function (MagicLinkMail $mail) use (&$url) {
        $url = $mail->url;

        return true;
    });

    return (string) $url;
}

function sentInvitationUrl(): string
{
    $url = null;
    Mail::assertSent(InvitationMail::class, function (InvitationMail $mail) use (&$url) {
        $url = $mail->url;

        return true;
    });

    return (string) $url;
}

function tokenFromUrl(string $url): string
{
    return basename((string) parse_url($url, PHP_URL_PATH));
}

/** A signed-in parent with a family (Erika Mustermann). */
function parentUser(): User
{
    $user = User::factory()->create(['email' => 'erika@example.com']);
    Member::factory()->withUser($user)->create(['name' => 'Erika']);

    return $user;
}
