<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\MagicLinkService;
use App\Services\Family\InvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

use function Illuminate\Support\defer;

/**
 * The link from the invitation mail. GET shows the family and a button;
 * POST sends a magic link to the invited address (mail scanners only GET).
 */
class InvitationController extends Controller
{
    public function show(string $token, InvitationService $invitations): Response
    {
        $invitation = $invitations->findOpen($token);

        if ($invitation === null) {
            return response()->view('auth.invitation-invalid', status: 410);
        }

        return response()->view('auth.invitation', [
            'token' => $token,
            'familyName' => $invitation->family->name,
            'memberName' => $invitation->member->name,
        ]);
    }

    public function send(string $token, InvitationService $invitations, MagicLinkService $magicLinks): RedirectResponse|Response
    {
        $invitation = $invitations->findOpen($token);

        if ($invitation === null) {
            return response()->view('auth.invitation-invalid', status: 410);
        }

        $locale = app()->getLocale();
        defer(fn () => $magicLinks->request($invitation->email, $locale, $invitation));

        return redirect()->route('login')->with('status', 'link-sent');
    }
}
