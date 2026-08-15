<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('manager.')->group(function (): void {
    Route::view('/', 'marketplace.home', ['role' => 'manager'])
        ->middleware(['auth', 'active', 'permission:users.view'])
        ->name('home');
});
