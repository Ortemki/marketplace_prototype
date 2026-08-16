<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('buyer')->name('buyer.')->group(function (): void {
    Route::view('/', 'marketplace.home', ['role' => 'buyer'])
        ->middleware(['auth', 'active', 'permission:assets.view'])
        ->name('home');

    Route::view('/assets/{asset}', 'buyer.asset')
        ->where('asset', '[a-z0-9-]+')
        ->middleware(['auth', 'active', 'permission:assets.view'])
        ->name('assets.show');

    Route::view('/recommendations', 'buyer.recommendations')
        ->middleware(['auth', 'active', 'permission:assets.view'])
        ->name('recommendations');

    Route::view('/profile', 'buyer.profile')
        ->middleware(['auth', 'active', 'permission:profile.update'])
        ->name('profile');

    Route::view('/messages', 'buyer.messages')
        ->middleware(['auth', 'active', 'permission:messages.send'])
        ->name('messages');
});
