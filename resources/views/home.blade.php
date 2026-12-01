<x-layouts.app :title="$family->name">
    <div>
        <p class="text-sm text-muted">{{ $family->name }}</p>
        <h1 class="text-2xl font-semibold">{{ __('Hello, :name!', ['name' => $me->name]) }}</h1>
    </div>

    <section class="card">
        <h2 class="text-lg font-semibold">{{ __('Tasks') }}</h2>
        <p class="mt-2 text-muted">{{ __('Tasks are coming next. For now, set up your family.') }}</p>
        <a href="{{ route('family.show') }}" class="btn-secondary mt-4">{{ __('Manage family') }}</a>
    </section>

    <section class="card">
        <h2 class="text-lg font-semibold">{{ __('Your family') }}</h2>
        <ul class="mt-3 divide-y divide-line">
            @foreach ($members as $member)
                <li class="flex items-center justify-between py-2">
                    <span>{{ $member->name }}</span>
                    <span class="text-sm text-muted">{{ $member->isParent() ? __('Parent') : __('Child') }}</span>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.app>
