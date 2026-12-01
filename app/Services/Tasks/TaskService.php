<?php

namespace App\Services\Tasks;

use App\Events\TaskCompleted;
use App\Models\Member;
use App\Models\Task;
use App\Models\User;
use App\Services\Family\FamilyService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * All changes to tasks. Rights: every family member creates tasks and ticks
 * any task off or reopens it; changing or deleting a task is up to its
 * creator and the parents. All writes are idempotent, so an offline client
 * can safely replay its queue.
 */
class TaskService
{
    public function __construct(private FamilyService $families) {}

    /**
     * All tasks of the user's family (403 without a family).
     *
     * @return Builder<Task>
     */
    public function visibleTo(User $user): Builder
    {
        $member = $this->families->memberOf($user);

        return Task::query()->where('family_id', $member->family_id);
    }

    /**
     * @param  array{title: string, notes?: string|null, due_on?: string|null, assignee_id?: string|null, id?: string|null}  $data
     */
    public function create(User $actor, array $data): Task
    {
        $me = $this->families->memberOf($actor);

        if (! empty($data['id'])) {
            $existing = Task::withTrashed()->whereKey($data['id'])->first();
            if ($existing !== null) {
                // Replayed request from an offline queue: same task, same answer.
                if ($existing->family_id === $me->family_id && $existing->created_by_id === $me->id) {
                    return $existing;
                }

                throw ValidationException::withMessages(['id' => __('This ID is already taken.')]);
            }
        }

        $task = new Task([
            'title' => $data['title'],
            'notes' => $data['notes'] ?? null,
            'due_on' => $data['due_on'] ?? null,
        ]);
        $task->forceFill([
            'family_id' => $me->family_id,
            'created_by_id' => $me->id,
            'assignee_id' => $this->assignee($me, $data['assignee_id'] ?? null)?->id,
        ]);

        if (! empty($data['id'])) {
            $task->forceFill(['id' => $data['id']]);
        }

        $task->save();

        return $task;
    }

    /**
     * @param  array{title?: string, notes?: string|null, due_on?: string|null, assignee_id?: string|null}  $data
     */
    public function update(User $actor, Task $task, array $data): Task
    {
        $me = $this->mayChange($actor, $task);

        $task->fill(array_intersect_key($data, array_flip(['title', 'notes', 'due_on'])));

        if (array_key_exists('assignee_id', $data)) {
            $task->forceFill(['assignee_id' => $this->assignee($me, $data['assignee_id'])?->id]);
        }

        $task->save();

        return $task;
    }

    public function delete(User $actor, Task $task): void
    {
        $this->mayChange($actor, $task);

        // Soft delete keeps a tombstone for offline clients.
        $task->delete();
    }

    public function complete(User $actor, Task $task): Task
    {
        $me = $this->sameFamily($actor, $task);

        $changed = DB::transaction(function () use ($task, $me) {
            // Only the first of two simultaneous clicks completes the task.
            $affected = Task::query()
                ->whereKey($task->id)
                ->whereNull('completed_at')
                ->update(['completed_at' => now(), 'completed_by_id' => $me->id, 'updated_at' => now()]);

            return $affected === 1;
        });

        $task->refresh();

        if ($changed && $task->created_by_id !== $me->id) {
            TaskCompleted::dispatch($task, $me);
        }

        return $task;
    }

    public function reopen(User $actor, Task $task): Task
    {
        $this->sameFamily($actor, $task);

        if ($task->isDone()) {
            $task->forceFill(['completed_at' => null, 'completed_by_id' => null])->save();
        }

        return $task;
    }

    private function mayChange(User $actor, Task $task): Member
    {
        $me = $this->sameFamily($actor, $task);

        if (! $me->isParent() && $task->created_by_id !== $me->id) {
            throw new AuthorizationException(__('Only the creator or a parent can change this task.'));
        }

        return $me;
    }

    private function sameFamily(User $actor, Task $task): Member
    {
        $me = $this->families->memberOf($actor);

        if ($task->family_id !== $me->family_id) {
            // Other families' tasks look like they do not exist.
            abort(404);
        }

        return $me;
    }

    private function assignee(Member $me, ?string $memberId): ?Member
    {
        if ($memberId === null || $memberId === '') {
            return null;
        }

        $member = Member::query()->whereKey($memberId)->where('family_id', $me->family_id)->first();

        if ($member === null) {
            throw ValidationException::withMessages(['assignee_id' => __('Choose a member of your family.')]);
        }

        return $member;
    }
}
