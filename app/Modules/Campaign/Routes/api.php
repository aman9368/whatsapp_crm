<?php

use App\Modules\Campaign\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

Route::prefix('campaigns')->group(function () {
    Route::get('/', [CampaignController::class, 'index']);
    Route::post('/', [CampaignController::class, 'store']);
    Route::post('/test-message', [CampaignController::class, 'sendTest']);
    
    Route::prefix('{campaign}')->group(function () {
        Route::get('/', [CampaignController::class, 'show']);
        Route::put('/', [CampaignController::class, 'update']);
        Route::delete('/', [CampaignController::class, 'destroy']);
        
        Route::post('/duplicate', [CampaignController::class, 'duplicate']);
        Route::post('/run', [CampaignController::class, 'run']);
        Route::post('/pause', [CampaignController::class, 'pause']);
        Route::post('/resume', [CampaignController::class, 'resume']);
        Route::post('/cancel', [CampaignController::class, 'cancel']);
        Route::get('/progress', [CampaignController::class, 'progress']);
        Route::get('/preview', [CampaignController::class, 'preview']);
    });
});
