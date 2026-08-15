<?php
declare(strict_types=1);

use App\Http\Controllers\Api\V1\Locale\SwitchLocaleController;
use Illuminate\Support\Facades\Route;

Route::name('api.v1.')->group(function (): void {
    Route::post('locale', SwitchLocaleController::class)->name('locale.switch');
});
