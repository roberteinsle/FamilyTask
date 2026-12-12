<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Contracts\Module;
use App\Modules\ModuleRegistry;
use Illuminate\Http\JsonResponse;

/** Active modules for the clients' navigation (PWA and native apps). */
class ModuleController extends Controller
{
    public function __invoke(ModuleRegistry $modules): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn (Module $module) => [
                'key' => $module->key(),
                'label' => $module->label(),
                'web_path' => '/'.ltrim(route($module->routeName(), absolute: false), '/'),
                'api_prefix' => '/api/'.trim($module->apiPrefix(), '/'),
            ], $modules->active()),
        ]);
    }
}
