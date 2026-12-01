<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\SafeRedirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Laravel's "password.confirm" page – without passwords: confirm with a
 * passkey, or sign in again (magic link, plus TOTP if enabled).
 */
class ConfirmIdentityController extends Controller
{
    public function show(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('account.confirm', ['hasPasskeys' => $user->passkeys()->exists()]);
    }

    public function reauthenticate(Request $request): RedirectResponse
    {
        $next = SafeRedirect::fromIntendedUrl($request->session()->get('url.intended')) ?? route('home', absolute: false);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login', ['next' => $next]);
    }
}
