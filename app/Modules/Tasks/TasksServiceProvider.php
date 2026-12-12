<?php

namespace App\Modules\Tasks;

use App\Modules\ModuleRegistry;
use Illuminate\Support\ServiceProvider;

class TasksServiceProvider extends ServiceProvider
{
    // Registered in register(), not boot(): the admin panel provider reads
    // the modules' Filament resources while it is being registered.
    public function register(): void
    {
        $this->app->make(ModuleRegistry::class)->register(new TasksModule);
    }
}
