<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Contacts\Http\Controllers\ContactController;
use App\Modules\Contacts\Http\Controllers\BroadcastListController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('contacts/import', [ContactController::class, 'import'])->name('contacts.import');
    Route::get('contacts/{contact}/message', [ContactController::class, 'messageCreate'])->name('contacts.message.create');
    Route::post('contacts/{contact}/message', [ContactController::class, 'messageStore'])->name('contacts.message.store');
    Route::resource('contacts', ContactController::class);

    // Broadcast Lists routes
    Route::resource('broadcast-lists', BroadcastListController::class)->names('broadcast_lists');
    Route::resource('broadcasts', BroadcastListController::class)->names('broadcasts');
});
