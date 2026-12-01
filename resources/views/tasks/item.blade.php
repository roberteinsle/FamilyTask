@props(['task', 'me'])
@php($done = $task->isDone())
<li class="task flex items-start gap-3 py-3" data-task-id="{{ $task->id }}" data-done="{{ $done ? '1' : '0' }}">
    <form method="POST" action="{{ $done ? route('tasks.reopen', $task) : route('tasks.complete', $task) }}" data-task-action="toggle">
        @csrf
        @method($done ? 'DELETE' : 'PUT')
        <button type="submit" class="task-check" aria-pressed="{{ $done ? 'true' : 'false' }}"
                aria-label="{{ $done ? __('Mark as not done: :title', ['title' => $task->title]) : __('Mark as done: :title', ['title' => $task->title]) }}"
                data-label-done="{{ __('Mark as not done: :title', ['title' => $task->title]) }}"
                data-label-open="{{ __('Mark as done: :title', ['title' => $task->title]) }}">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
        </button>
    </form>
    <div class="min-w-0 flex-1">
        <p class="task-title break-words font-medium">{{ $task->title }}</p>
        <p class="text-sm text-muted">
            @if ($task->assignee)
                {{ $task->assignee->is($me) ? __('for you') : __('for :name', ['name' => $task->assignee->name]) }}
            @else
                {{ __('for everyone') }}
            @endif
            @if ($task->due_on)
                · <span class="{{ ! $done && $task->due_on->isPast() && ! $task->due_on->isToday() ? 'text-danger' : '' }}">{{ __('due :date', ['date' => $task->due_on->locale(app()->getLocale())->isoFormat('ll')]) }}</span>
            @endif
            @if ($done && $task->completer)
                · {{ $task->completer->is($me) ? __('done by you') : __('done by :name', ['name' => $task->completer->name]) }}
            @endif
        </p>
    </div>
    @if ($me->isParent() || $task->created_by_id === $me->id)
        <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-task-action="delete">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-link text-muted hover:text-danger" aria-label="{{ __('Delete: :title', ['title' => $task->title]) }}">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
            </button>
        </form>
    @endif
</li>
