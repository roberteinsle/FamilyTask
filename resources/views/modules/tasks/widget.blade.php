{{-- Home page card of the tasks module (App\Modules\Tasks\OpenTasksWidget). --}}
<section class="card" data-widget="tasks">
    <div class="flex items-baseline justify-between gap-3">
        <h2 class="text-lg font-semibold">{{ __('Tasks') }}</h2>
        <a href="{{ route('tasks.index') }}" class="btn-link">{{ __('Show all') }}</a>
    </div>
    <p class="mt-1 text-muted">{{ trans_choice('{0} Nothing to do. Enjoy the day!|{1} One open task|[2,*] :count open tasks', $openCount, ['count' => $openCount]) }}</p>
    @if ($tasks->isNotEmpty())
        <ul class="mt-2 divide-y divide-line">
            @foreach ($tasks as $task)
                <li class="py-2">
                    <p class="break-words font-medium">{{ $task->title }}</p>
                    <p class="text-sm text-muted">
                        @if ($task->assignee)
                            {{ $task->assignee->is($me) ? __('for you') : __('for :name', ['name' => $task->assignee->name]) }}
                        @else
                            {{ __('for everyone') }}
                        @endif
                        @if ($task->due_on)
                            · <span class="{{ $task->due_on->isPast() && ! $task->due_on->isToday() ? 'text-danger' : '' }}">{{ __('due :date', ['date' => $task->due_on->locale(app()->getLocale())->isoFormat('ll')]) }}</span>
                        @endif
                    </p>
                </li>
            @endforeach
        </ul>
    @endif
    <a href="{{ route('tasks.index') }}" class="btn-secondary mt-4">{{ __('Add task') }}</a>
</section>
