<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Modules\Meetings\Jobs\SyncMeetingsJob;
use App\Modules\Meetings\Jobs\RefreshMeetingAccountTokenJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Meetings Module Scheduler
|--------------------------------------------------------------------------
*/

// Sync meeting statuses across providers every 15 minutes
Schedule::job(new SyncMeetingsJob())->everyFifteenMinutes()
    ->withoutOverlapping()
    ->name('meetings:sync-meetings');

// Automatically refresh OAuth tokens for active accounts near expiration every hour
Schedule::job(new RefreshMeetingAccountTokenJob())->hourly()
    ->withoutOverlapping()
    ->name('meetings:refresh-tokens');
