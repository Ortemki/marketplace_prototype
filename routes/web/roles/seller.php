<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('seller')->name('seller.')->group(function (): void {
    Route::view('/', 'seller.home')
        ->middleware(['auth', 'active', 'permission:assets.view'])
        ->name('home');

    Route::view('/buyers', 'seller.buyers')
        ->middleware(['auth', 'active', 'permission:buyers.view'])
        ->name('buyers');

    Route::view('/messages', 'seller.messages')
        ->middleware(['auth', 'active', 'permission:messages.send'])
        ->name('messages');
});
