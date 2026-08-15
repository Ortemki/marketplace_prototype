<?php
declare(strict_types=1);

use App\Http\Controllers\Home\ShowHomePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowHomePageController::class)->name('home');
