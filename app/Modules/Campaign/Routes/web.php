<?php

use App\Modules\Campaign\Http\Controllers\CampaignWebController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('campaigns')->name('campaigns.')->group(function () {
    Route::get('/', [CampaignWebController::class, 'index'])->name('index');
    Route::get('/create', [CampaignWebController::class, 'create'])->name('create');
    Route::post('/', [CampaignWebController::class, 'store'])->name('store');
    
    Route::prefix('{campaign}')->group(function () {
        Route::get('/', [CampaignWebController::class, 'show'])->name('show');
        Route::get('/edit', [CampaignWebController::class, 'edit'])->name('edit');
        Route::put('/', [CampaignWebController::class, 'update'])->name('update');
        Route::delete('/', [CampaignWebController::class, 'destroy'])->name('destroy');
        
        Route::post('/duplicate', [CampaignWebController::class, 'duplicate'])->name('duplicate');
        Route::post('/run', [CampaignWebController::class, 'run'])->name('run');
        Route::post('/pause', [CampaignWebController::class, 'pause'])->name('pause');
        Route::post('/resume', [CampaignWebController::class, 'resume'])->name('resume');
        Route::post('/cancel', [CampaignWebController::class, 'cancel'])->name('cancel');
    });
});
