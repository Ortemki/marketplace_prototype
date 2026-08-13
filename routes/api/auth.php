<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('api.auth.')->group(function (): void {
    // API authentication (login, register, logout).
});
