<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('manager.')->group(function (): void {
    Route::view('/', 'manager.home')
        ->middleware(['auth', 'active', 'role:manager', 'permission:users.view'])
        ->name('home');

    Route::view('/users', 'manager.users')
        ->middleware(['auth', 'active', 'role:manager', 'permission:users.view'])
        ->name('users');

    Route::view('/users/{user}', 'manager.user')
        ->middleware(['auth', 'active', 'role:manager', 'permission:users.view'])
        ->whereNumber('user')
        ->name('users.show');

    Route::view('/assets', 'manager.assets')
        ->middleware(['auth', 'active', 'role:manager', 'permission:assets.view'])
        ->name('assets');
});
