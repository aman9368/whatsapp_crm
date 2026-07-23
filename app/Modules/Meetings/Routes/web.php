<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Meetings\Http\Controllers\MeetingController;
use App\Modules\Meetings\Http\Controllers\ZoomOAuthController;
use App\Modules\Meetings\Http\Controllers\ZoomWebhookController;

Route::middleware(['web', 'auth'])->group(function () {
    // Meetings UI / Resource Management
    Route::post('meetings/sync', [MeetingController::class, 'sync'])->name('meetings.sync');
    Route::post('meetings/{meeting}/cancel', [MeetingController::class, 'cancel'])->name('meetings.cancel');
    Route::resource('meetings', MeetingController::class);

    // Zoom OAuth Connect & Disconnect routes
    Route::post('zoom/connect', [ZoomOAuthController::class, 'connect'])->name('zoom.connect');
    Route::post('zoom/disconnect/{account}', [ZoomOAuthController::class, 'disconnect'])->name('zoom.disconnect');
});

// OAuth Callback & Webhooks (Public routes)
Route::middleware(['web'])->group(function () {
    Route::get('zoom/oauth/callback', [ZoomOAuthController::class, 'callback'])->name('zoom.oauth.callback');
    Route::post('zoom/webhook', [ZoomWebhookController::class, 'handle'])->name('zoom.webhook');
});
