<x-layouts.app :title="$family->name">
    <div>
        <p class="text-sm text-muted">{{ $family->name }}</p>
        <h1 class="text-2xl font-semibold">{{ __('Hello, :name!', ['name' => $me->name]) }}</h1>
    </div>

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
        <p data-push-state="install" class="mt-1 text-muted" hidden>{{ __('On iPhone and iPad, notifications only work in the installed app: tap Share, then "Add to Home Screen", and open :app from there.', ['app' => config('app.name')]) }}</p>
        <p data-push-state="denied" class="mt-1 text-muted" hidden>{{ __('Notifications are blocked for this site. You can allow them in your browser or system settings.') }}</p>
        <p data-push-state="error" class="error" hidden>{{ __('That did not work. Please try again later.') }}</p>
    </section>

    {{-- Cards of the active modules (App\Modules\ModuleRegistry). --}}
    @foreach ($widgets as $widget)
        @include($widget['view'], $widget['data'])
    @endforeach
</x-layouts.app>
