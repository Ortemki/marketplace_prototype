<?php
declare(strict_types=1);

use App\Http\Controllers\Api\V1\Auth\Login\LoginController;
use App\Http\Controllers\Api\V1\Auth\Logout\LogoutController;
use App\Http\Controllers\Api\V1\Auth\Me\MeController;
use App\Http\Controllers\Api\V1\Auth\Register\RegisterController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('api.v1.auth.')->group(function (): void {
    Route::post('register', RegisterController::class)->name('register');
    Route::post('login', LoginController::class)->name('login');

    Route::middleware(['auth', 'active'])->group(function (): void {
        Route::post('logout', LogoutController::class)->name('logout');
        Route::get('me', MeController::class)->name('me');
    });
});
