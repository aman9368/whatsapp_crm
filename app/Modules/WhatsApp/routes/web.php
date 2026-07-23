<?php

use App\Modules\WhatsApp\Http\Controllers\WhatsAppTemplateController;
use App\Modules\WhatsApp\Http\Controllers\BroadcastController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('templates/sync', [WhatsAppTemplateController::class, 'sync'])->name('templates.sync');
    Route::resource('templates', WhatsAppTemplateController::class);

    Route::post('broadcasts/process-queue', [BroadcastController::class, 'processQueue'])->name('broadcasts.process_queue');
    Route::resource('broadcasts', BroadcastController::class);
});
