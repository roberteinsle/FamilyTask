<x-layouts.app :title="__('Link expired')">
    <div class="card mx-auto w-full max-w-md">
        <h1 class="text-2xl font-semibold">{{ __('This link is no longer valid') }}</h1>
        <p class="mt-2 text-muted">{{ __('Links work only once and expire after a short time. Please request a new one.') }}</p>
        <a href="{{ route('login') }}" class="btn-primary mt-6">{{ __('Request a new link') }}</a>
    </div>
</x-layouts.app>
