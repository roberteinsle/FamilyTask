<?php

namespace Tests\Support;

use App\Models\PushSubscription;
use App\Services\Push\PushMessage;
use App\Services\Push\PushSender;

/** Records pushes instead of sending them. */
class FakePushSender implements PushSender
{
    /** @var list<array{endpoints: list<string>, message: PushMessage}> */
    public array $sent = [];

    public function send(iterable $subscriptions, PushMessage $message): void
    {
        $endpoints = [];
        foreach ($subscriptions as $subscription) {
            /** @var PushSubscription $subscription */
            $endpoints[] = $subscription->endpoint;
        }

        $this->sent[] = ['endpoints' => $endpoints, 'message' => $message];
    }
}
