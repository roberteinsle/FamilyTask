<?php

namespace App\Events;

use App\Models\Member;
use App\Models\Task;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * A task was ticked off. Fired once per change, only when someone other than
 * the creator completed it. The push notification to the creator hooks in here.
 */
class TaskCompleted
{
    use Dispatchable;

    public function __construct(public Task $task, public Member $completedBy) {}
}
