<?php
declare(strict_types=1);

use App\Http\Controllers\Locale\SwitchLocaleController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::post('locale', SwitchLocaleController::class)->name('locale.switch');
});
