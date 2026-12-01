<x-layouts.app :title="$family->name">
    <div>
        <p class="text-sm text-muted">{{ $family->name }}</p>
        <h1 class="text-2xl font-semibold">{{ __('Hello, :name!', ['name' => $me->name]) }}</h1>
    </div>

    <p id="offline-notice" class="notice" role="status" hidden>{{ __('You are offline. Your changes are saved on this device and sent as soon as you are back online.') }}</p>
    <p id="sync-error" class="error" role="alert" hidden></p>

    {{-- Filled in by resources/js/push.js; stays hidden without JavaScript or push keys. --}}
    <section id="push-card" class="card" hidden>
        <h2 class="text-lg font-semibold">{{ __('Notifications') }}</h2>
        <div data-push-state="off" hidden>
            <p class="mt-1 text-muted">{{ __('Get a message on this device when someone finishes a task you created.') }}</p>
            <button type="button" class="btn-primary mt-3" data-push-action="on">{{ __('Turn on notifications') }}</button>
        </div>
        <div data-push-state="on" hidden>
            <p class="mt-1 text-muted">{{ __('Notifications are on for this device.') }}</p>
            <button type="button" class="btn-link mt-2" data-push-action="off">{{ __('Turn off') }}</button>
        </div>
        <p data-push-state="install" class="mt-1 text-muted" hidden>{{ __('On iPhone and iPad, notifications only work in the installed app: tap Share, then "Add to Home Screen", and open FamilyTask from there.') }}</p>
        <p data-push-state="denied" class="mt-1 text-muted" hidden>{{ __('Notifications are blocked for this site. You can allow them in your browser or system settings.') }}</p>
        <p data-push-state="error" class="error" hidden>{{ __('That did not work. Please try again later.') }}</p>
    </section>

    <section class="card">
        <h2 class="text-lg font-semibold">{{ __('New task') }}</h2>
        <form method="POST" action="{{ route('tasks.store') }}" class="mt-3 flex flex-col gap-3" data-task-action="create">
            @csrf
            <input type="hidden" name="id" value="">
            <div>
                <label for="task-title" class="sr-only">{{ __('What needs doing?') }}</label>
                <input id="task-title" name="title" type="text" required maxlength="200" class="input" placeholder="{{ __('What needs doing?') }}" value="{{ old('title') }}">
                @error('title')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="task-assignee" class="field-label">{{ __('For') }}</label>
                    <select id="task-assignee" name="assignee_id" class="input">
                        <option value="">{{ __('Everyone') }}</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected(old('assignee_id') === $member->id)>{{ $member->is($me) ? __('Me') : $member->name }}</option>
                        @endforeach
                    </select>
                    @error('assignee_id')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="task-due" class="field-label">{{ __('Due (optional)') }}</label>
                    <input id="task-due" name="due_on" type="date" class="input" value="{{ old('due_on') }}">
                    @error('due_on')<p class="error">{{ $message }}</p>@enderror
                </div>
            </div>
            <button type="submit" class="btn-primary">{{ __('Add task') }}</button>
        </form>
    </section>

    <section class="card">
        <h2 class="text-lg font-semibold">{{ __('To do') }}</h2>
        <ul id="open-tasks" class="mt-1 divide-y divide-line">
            @foreach ($openTasks as $task)
                @include('tasks.item', ['task' => $task, 'me' => $me])
            @endforeach
        </ul>
        <p id="no-open-tasks" class="mt-2 text-muted" @if ($openTasks->isNotEmpty()) hidden @endif>{{ __('Nothing to do. Enjoy the day!') }}</p>
    </section>

    <section class="card">
        <h2 class="text-lg font-semibold">{{ __('Done recently') }}</h2>
        <ul id="done-tasks" class="mt-1 divide-y divide-line">
            @foreach ($doneTasks as $task)
                @include('tasks.item', ['task' => $task, 'me' => $me])
            @endforeach
        </ul>
    </section>

    {{-- Shown for tasks created on this device that the server has not confirmed yet. --}}
    <template id="pending-task">
        <li class="task flex items-start gap-3 py-3" data-pending="1">
            <span class="task-check" aria-hidden="true"></span>
            <div class="min-w-0 flex-1">
                <p class="task-title break-words font-medium"></p>
                <p class="text-sm text-muted">{{ __('Waiting to be sent…') }}</p>
            </div>
        </li>
    </template>
</x-layouts.app>
