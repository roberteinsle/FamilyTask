<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Services\Push\PushSender;
use Illuminate\Notifications\Notification;

/**
 * Laravel notification channel for Web Push; notifications implement
 * HasWebPush. APNs for a native app can be added later as another channel.
 */
class WebPushChannel
{
    public function __construct(private PushSender $sender) {}

    public function send(object $notifiable, Notification $notification): void
    {
        if (! $notifiable instanceof User || ! $notification instanceof HasWebPush) {
            return;
        }

        $subscriptions = $notifiable->pushSubscriptions()->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        $this->sender->send($subscriptions, $notification->toWebPush($notifiable));
    }
}
