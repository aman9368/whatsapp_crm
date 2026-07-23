<?php

namespace App\Modules\Meetings\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Modules\Meetings\Models\MeetingAccount;
use App\Modules\Meetings\Services\OAuthService;

class RefreshMeetingAccountTokenJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(OAuthService $oauthService): void
    {
        // Find accounts whose token expires within the next 30 minutes
        $expiringAccounts = MeetingAccount::where('status', 'active')
            ->where('token_expires_at', '<=', now()->addMinutes(30))
            ->get();

        foreach ($expiringAccounts as $account) {
            try {
                $oauthService->refreshTokenIfNeeded($account);
            } catch (\Throwable $e) {
                // Log failure
            }
        }
    }
}
