<?php

namespace App\Modules\Meetings\Console\Commands;

use Illuminate\Console\Command;
use App\Modules\Meetings\Services\SyncService;

class SyncMeetingsCommand extends Command
{
    protected $signature = 'meetings:sync {--business= : Specific business ID to sync}';
    protected $description = 'Synchronize meetings across connected provider accounts';

    public function handle(SyncService $syncService): int
    {
        $businessId = $this->option('business');
        $this->info("Starting meeting synchronization...");

        $count = $syncService->syncAllActiveAccounts($businessId);

        $this->info("Sync completed! Synced {$count} meetings.");

        return Command::SUCCESS;
    }
}
