<?php

namespace App\Services\Push;

use App\Models\PushSubscription;
use App\Models\User;

/** Stores and removes the push subscriptions of a browser. */
class PushSubscriptionService
{
    /**
     * Saves the browser's subscription for the user. A browser that was
     * subscribed for another account (shared device) moves to this one.
     */
    public function subscribe(User $user, string $endpoint, string $publicKey, string $authToken, string $contentEncoding): PushSubscription
    {
        $subscription = PushSubscription::query()->where('endpoint_hash', self::hash($endpoint))->first() ?? new PushSubscription;
        $subscription->forceFill([
            'user_id' => $user->id,
            'endpoint' => $endpoint,
            'endpoint_hash' => self::hash($endpoint),
            'public_key' => $publicKey,
            'auth_token' => $authToken,
            'content_encoding' => $contentEncoding,
        ])->save();

        return $subscription;
    }

    public function unsubscribe(User $user, string $endpoint): void
    {
        $user->pushSubscriptions()->where('endpoint_hash', self::hash($endpoint))->delete();
    }

    public function forgetEndpoint(string $endpoint): void
    {
        PushSubscription::query()->where('endpoint_hash', self::hash($endpoint))->delete();
    }

    public static function hash(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
