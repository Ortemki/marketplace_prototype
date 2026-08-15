<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('seller')->name('api.v1.seller.')->middleware(['auth', 'active'])->group(function (): void {
    //
});
