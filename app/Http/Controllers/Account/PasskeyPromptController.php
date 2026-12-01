<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\LoginSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Offered after a sign-in without passkey (standard: suggest a passkey after the first magic link). */
class PasskeyPromptController extends Controller
{
    public function show(Request $request, LoginSession $login): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->passkeys()->exists()) {
            return redirect($login->targetFor($request));
        }

        return view('account.passkey-prompt', ['next' => $login->targetFor($request, consume: false)]);
    }

    public function dismiss(Request $request, LoginSession $login): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->forceFill(['passkey_prompt_dismissed_at' => now()])->save();

        return redirect($login->targetFor($request));
    }
}
