<?php

use App\Http\Controllers\Api\FamilyController;
use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\MemberController;
use Illuminate\Support\Facades\Route;

// JSON API for the PWA (session cookie via Sanctum) and later native apps (tokens).
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::get('/me', MeController::class)->name('api.me');

    Route::get('/family', [FamilyController::class, 'show'])->name('api.family.show');
    Route::post('/family', [FamilyController::class, 'store'])->middleware('throttle:family-write')->name('api.family.store');
    Route::patch('/family', [FamilyController::class, 'update'])->middleware('throttle:family-write')->name('api.family.update');

    Route::get('/members', [MemberController::class, 'index'])->name('api.members.index');
    Route::middleware('throttle:family-write')->group(function () {
        Route::post('/members', [MemberController::class, 'store'])->name('api.members.store');
        Route::patch('/members/{member}', [MemberController::class, 'update'])->name('api.members.update');
        Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('api.members.destroy');
    });
    Route::post('/members/{member}/invitation', [MemberController::class, 'invite'])
        ->middleware('throttle:invite')
        ->name('api.members.invite');
});
