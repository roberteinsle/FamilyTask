<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PushSubscriptionRequest;
use App\Models\User;
use App\Services\Push\PushSubscriptionService;
use Illuminate\Http\Response;

class PushSubscriptionController extends Controller
{
    public function __construct(private PushSubscriptionService $subscriptions) {}

    public function store(PushSubscriptionRequest $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $this->subscriptions->subscribe(
            $user,
            $request->string('endpoint')->toString(),
            $request->string('keys.p256dh')->toString(),
            $request->string('keys.auth')->toString(),
            $request->string('content_encoding', 'aes128gcm')->toString(),
        );

        return response()->noContent();
    }

    public function destroy(PushSubscriptionRequest $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $this->subscriptions->unsubscribe($user, $request->string('endpoint')->toString());

        return response()->noContent();
    }
}
