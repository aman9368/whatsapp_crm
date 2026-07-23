<?php

use App\Modules\WhatsApp\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('whatsapp/webhook', [WebhookController::class, 'verifyWebhook']);
Route::post('whatsapp/webhook', [WebhookController::class, 'handleWebhook']);
