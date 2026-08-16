<?php
declare(strict_types=1);

use App\Http\Controllers\Api\V1\Buyer\Assets\GetAssetPurchaseQuoteController;
use App\Http\Controllers\Api\V1\Buyer\Assets\GetBuyerAssetController;
use App\Http\Controllers\Api\V1\Buyer\Assets\ListBuyerAssetsController;
use App\Http\Controllers\Api\V1\Buyer\Assets\ListBuyerRecommendationsController;
use App\Http\Controllers\Api\V1\Buyer\Assets\PurchaseAssetController;
use App\Http\Controllers\Api\V1\Buyer\Messages\ListBuyerConversationMessagesController;
use App\Http\Controllers\Api\V1\Buyer\Messages\ListBuyerConversationsController;
use App\Http\Controllers\Api\V1\Buyer\Messages\SendBuyerMessageController;
use App\Http\Controllers\Api\V1\Buyer\Profile\GetBuyerProfileController;
use App\Http\Controllers\Api\V1\Buyer\Profile\UpdateBuyerProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('buyer')->name('api.v1.buyer.')->middleware(['auth', 'active', 'role:buyer'])->group(function (): void {
    Route::middleware('permission:assets.view')->group(function (): void {
        Route::get('assets', ListBuyerAssetsController::class)->name('assets.index');
        Route::get('recommendations', ListBuyerRecommendationsController::class)->name('recommendations.index');
        Route::get('assets/{asset}', GetBuyerAssetController::class)
            ->where('asset', '[a-z0-9-]+')
            ->name('assets.show');
    });

    Route::middleware('permission:assets.purchase')->group(function (): void {
        Route::get('assets/{asset}/purchase-quote', GetAssetPurchaseQuoteController::class)
            ->where('asset', '[a-z0-9-]+')
            ->name('assets.purchase-quote');
        Route::post('assets/{asset}/purchase', PurchaseAssetController::class)
            ->where('asset', '[a-z0-9-]+')
            ->name('assets.purchase');
    });

    Route::middleware('permission:profile.update')->group(function (): void {
        Route::get('profile', GetBuyerProfileController::class)->name('profile.show');
        Route::put('profile', UpdateBuyerProfileController::class)->name('profile.update');
    });

    Route::middleware('permission:messages.send')->group(function (): void {
        Route::get('conversations', ListBuyerConversationsController::class)->name('conversations.index');
        Route::get('conversations/{seller}/{asset}/messages', ListBuyerConversationMessagesController::class)
            ->whereNumber('seller')
            ->whereNumber('asset')
            ->name('conversations.messages');
        Route::post('messages', SendBuyerMessageController::class)->name('messages.store');
    });
});
