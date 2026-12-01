<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Services\Push\PushMessage;

/** A notification that can be sent through WebPushChannel. */
interface HasWebPush
{
    public function toWebPush(User $notifiable): PushMessage;
}
