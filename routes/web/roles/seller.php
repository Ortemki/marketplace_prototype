<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('seller')->name('seller.')->group(function (): void {
    Route::view('/', 'marketplace.home', ['role' => 'seller'])
        ->middleware(['auth', 'active', 'permission:buyers.view'])
        ->name('home');
});
