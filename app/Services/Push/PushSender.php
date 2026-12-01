<?php

namespace App\Services\Push;

use App\Models\PushSubscription;

/** Sends push messages to browsers. Tests bind a fake. */
interface PushSender
{
    /**
     * @param  iterable<PushSubscription>  $subscriptions
     */
    public function send(iterable $subscriptions, PushMessage $message): void;
}
