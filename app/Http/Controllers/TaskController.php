<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Services\Tasks\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Plain form fallback for the task list. With JavaScript, the page talks to
 * the JSON API instead (and queues changes while offline).
 */
class TaskController extends Controller
{
    public function __construct(private TaskService $tasks) {}

    public function store(TaskRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        /** @var array{title: string, notes?: string|null, due_on?: string|null, assignee_id?: string|null, id?: string|null} $data */
        $data = $request->validated();
        $this->tasks->create($user, $data);

        return redirect()->route('home');
    }

    public function complete(Request $request, Task $task): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->tasks->complete($user, $task);

        return redirect()->route('home');
    }

    public function reopen(Request $request, Task $task): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->tasks->reopen($user, $task);

        return redirect()->route('home');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->tasks->delete($user, $task);

        return redirect()->route('home');
    }
}
