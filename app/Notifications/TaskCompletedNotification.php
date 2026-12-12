<?php

namespace App\Notifications;

use App\Models\Member;
use App\Models\Task;
use App\Models\User;
use App\Notifications\Channels\HasWebPush;
use App\Notifications\Channels\WebPushChannel;
use App\Services\Push\PushMessage;
use Illuminate\Notifications\Notification;

/** Tells the creator of a task that someone ticked it off. */
class TaskCompletedNotification extends Notification implements HasWebPush
{
    public function __construct(public Task $task, public Member $completedBy) {}

    /**
     * @return list<class-string>
     */
    public function via(object $notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush(User $notifiable): PushMessage
    {
        $locale = $notifiable->locale ?: (string) config('app.locale');

        return new PushMessage(
            title: __(':name finished a task', ['name' => $this->completedBy->name], $locale),
            body: $this->task->title,
            url: '/tasks',
            tag: 'task-'.$this->task->id,
        );
    }
}
