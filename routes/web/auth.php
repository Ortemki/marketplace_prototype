<?php
declare(strict_types=1);

use App\Http\Controllers\Auth\Login\ShowLoginPageController;
use App\Http\Controllers\Auth\Register\ShowRegisterPageController;
use App\Http\Controllers\Auth\Suspended\ShowAccountSuspendedPageController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->name('auth.')->group(function (): void {
    Route::get('/register', ShowRegisterPageController::class)->name('register');
    Route::get('/login', ShowLoginPageController::class)->name('login');
});

Route::get('/account-suspended', ShowAccountSuspendedPageController::class)->name('account.suspended');
