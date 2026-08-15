<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('api.v1.manager.')->middleware(['auth', 'active'])->group(function (): void {
    //
});
