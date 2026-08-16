<?php
declare(strict_types=1);

use App\Http\Controllers\Api\V1\Seller\Assets\ListSellerAssetsController;
use App\Http\Controllers\Api\V1\Seller\Assets\StoreSellerAssetController;
use App\Http\Controllers\Api\V1\Seller\Buyers\ListSellerBuyersController;
use App\Http\Controllers\Api\V1\Seller\Messages\ListSellerConversationMessagesController;
use App\Http\Controllers\Api\V1\Seller\Messages\ListSellerConversationsController;
use App\Http\Controllers\Api\V1\Seller\Messages\SendSellerMessageController;
use App\Http\Controllers\Api\V1\Seller\Profile\GetSellerProfileController;
use App\Http\Controllers\Api\V1\Seller\Profile\UpdateSellerProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('seller')->name('api.v1.seller.')->middleware(['auth', 'active', 'role:seller'])->group(function (): void {
    Route::middleware('permission:profile.update')->group(function (): void {
        Route::get('profile', GetSellerProfileController::class)->name('profile.show');
        Route::put('profile', UpdateSellerProfileController::class)->name('profile.update');
    });

    Route::middleware('permission:assets.view')->group(function (): void {
        Route::get('assets', ListSellerAssetsController::class)->name('assets.index');
    });

    Route::middleware('permission:assets.create')->group(function (): void {
        Route::post('assets', StoreSellerAssetController::class)->name('assets.store');
    });

    Route::middleware('permission:buyers.view')->group(function (): void {
        Route::get('buyers', ListSellerBuyersController::class)->name('buyers.index');
    });

    Route::middleware('permission:messages.send')->group(function (): void {
        Route::get('conversations', ListSellerConversationsController::class)->name('conversations.index');
        Route::get('conversations/{buyer}/{asset}/messages', ListSellerConversationMessagesController::class)
            ->whereNumber('buyer')
            ->whereNumber('asset')
            ->name('conversations.messages');
        Route::post('messages', SendSellerMessageController::class)->name('messages.store');
    });
});
