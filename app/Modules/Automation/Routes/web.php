<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('automations')
    ->group(function () {
        // Automation web interface endpoints will be registered here
    });
