<?php

namespace App\Modules\Meetings\Console\Commands;

use Illuminate\Console\Command;
use App\Modules\Meetings\Jobs\RefreshMeetingAccountTokenJob;

class RefreshTokensCommand extends Command
{
    protected $signature = 'meetings:refresh-tokens';
    protected $description = 'Refresh expiring OAuth tokens for all meeting accounts';

    public function handle(): int
    {
        $this->info("Triggering OAuth token refresh...");
        RefreshMeetingAccountTokenJob::dispatch();
        $this->info("Token refresh job queued successfully.");

        return Command::SUCCESS;
    }
}
