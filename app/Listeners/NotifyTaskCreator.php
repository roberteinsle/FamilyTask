<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Notifications\TaskCompletedNotification;

/**
 * Pushes "X is done" to the account of the task's creator. Runs after the
 * response (defer), so a slow push service never delays the tick.
 */
class NotifyTaskCreator
{
    public function handle(TaskCompleted $event): void
    {
        $creator = $event->task->creator()->with('user')->first()?->user;

        if ($creator === null) {
            return;
        }

        $notification = new TaskCompletedNotification($event->task, $event->completedBy);
        defer(fn () => $creator->notify($notification));
    }
}
