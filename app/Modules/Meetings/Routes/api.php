<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Meetings\Http\Controllers\MeetingController;

Route::middleware(['api', 'auth:sanctum'])->prefix('api/v1')->group(function () {
    Route::get('/meetings', [MeetingController::class, 'apiIndex']);
    Route::post('/meetings', [MeetingController::class, 'apiStore']);
    Route::get('/meetings/{id}', [MeetingController::class, 'apiShow']);
    Route::patch('/meetings/{id}', [MeetingController::class, 'apiUpdate']);
    Route::delete('/meetings/{id}', [MeetingController::class, 'apiDestroy']);
    Route::post('/meetings/{id}/cancel', [MeetingController::class, 'apiCancel']);
    Route::post('/meetings/sync', [MeetingController::class, 'apiSync']);
});
