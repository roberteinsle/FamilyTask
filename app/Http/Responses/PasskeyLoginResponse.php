<?php

namespace App\Http\Responses;

use App\Models\User;
use App\Services\Auth\LoginSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse as Contract;
use Symfony\Component\HttpFoundation\Response;

/** The package has signed in and regenerated the session; we finish the sign-in. */
class PasskeyLoginResponse implements Contract
{
    public function __construct(private LoginSession $login) {}

    /**
     * @param  Request  $request
     */
    public function toResponse($request): Response
    {
        /** @var User $user */
        $user = $request->user();

        $this->login->afterSignIn($request, $user, LoginSession::METHOD_PASSKEY);
        $target = $this->login->targetFor($request);

        return $request->wantsJson()
            ? new JsonResponse(['redirect' => $target])
            : redirect($target);
    }
}
