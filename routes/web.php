<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Jobs\PrintMessageJob;

Route::get('/test', function () {

    PrintMessageJob::dispatch();

    return "Job Added";
});

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// Temporary Test Routes for WhatsApp API
Route::get('/test-whatsapp-templates', function (\App\Modules\WhatsApp\Services\WhatsAppService $whatsapp) {
    return response()->json($whatsapp->getTemplates());
});

Route::get('/test-whatsapp-message', function (\Illuminate\Http\Request $request, \App\Modules\WhatsApp\Services\WhatsAppService $whatsapp) {
    $phone = $request->query('phone');

    if (!$phone) {
        return "Please provide a phone number in the URL, like this: ?phone=1234567890";
    }

    // Using the default Meta hello_world template
    $response = $whatsapp->sendTemplateMessage($phone, 'hello_world');

    return response()->json($response);
});
