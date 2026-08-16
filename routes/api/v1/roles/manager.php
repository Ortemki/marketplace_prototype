<?php
declare(strict_types=1);

use App\Http\Controllers\Api\V1\Manager\Assets\ListManagerAssetsController;
use App\Http\Controllers\Api\V1\Manager\Assets\UpdateManagerAssetVisibilityController;
use App\Http\Controllers\Api\V1\Manager\Users\GetManagerUserController;
use App\Http\Controllers\Api\V1\Manager\Users\ListManagerUsersController;
use App\Http\Controllers\Api\V1\Manager\Users\UpdateManagerUserStatusController;
use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('api.v1.manager.')->middleware(['auth', 'active', 'role:manager'])->group(function (): void {
    Route::middleware('permission:users.view')->group(function (): void {
        Route::get('users', ListManagerUsersController::class)->name('users.index');
        Route::get('users/{user}', GetManagerUserController::class)
            ->whereNumber('user')
            ->name('users.show');
    });

    Route::middleware('permission:users.moderate')->group(function (): void {
        Route::patch('users/{user}/status', UpdateManagerUserStatusController::class)
            ->whereNumber('user')
            ->name('users.status');
    });

    Route::middleware('permission:assets.view')->group(function (): void {
        Route::get('assets', ListManagerAssetsController::class)->name('assets.index');
    });

    Route::middleware('permission:assets.moderate')->group(function (): void {
        Route::patch('assets/{asset}/visibility', UpdateManagerAssetVisibilityController::class)
            ->whereNumber('asset')
            ->name('assets.visibility');
    });
});
