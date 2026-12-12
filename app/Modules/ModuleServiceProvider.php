<?php

namespace App\Modules;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

/**
 * Provides the module registry. Each module has its own service provider
 * (listed after this one in bootstrap/providers.php) that registers it.
 */
class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleRegistry::class);
    }

    public function boot(): void
    {
        View::composer('components.layouts.app', function (ViewInstance $view): void {
            $view->with('modules', $this->app->make(ModuleRegistry::class)->active());
        });
    }
}
