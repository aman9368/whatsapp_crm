<?php

namespace App\Modules\Meetings\Services;

use App\Modules\Meetings\Contracts\MeetingAccountRepositoryInterface;
use App\Modules\Meetings\Contracts\MeetingRepositoryInterface;
use App\Modules\Meetings\Models\Meeting;
use App\Modules\Meetings\Models\MeetingAccount;
use App\Modules\Meetings\Events\MeetingSynced;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncService
{
    public function __construct(
        protected ProviderResolver $resolver,
        protected OAuthService $oauthService,
        protected MeetingRepositoryInterface $meetingRepo,
        protected MeetingAccountRepositoryInterface $accountRepo
    ) {}

    public function syncAccountMeetings(MeetingAccount $account): int
    {
        $account = $this->oauthService->refreshTokenIfNeeded($account);
        $providerInstance = $this->resolver->resolve($account->provider);

        // Fetch meetings list from provider API
        $remoteList = $providerInstance->syncMeetings($account);
        $syncedCount = 0;
        $remoteMeetingIds = [];

        foreach ($remoteList as $remoteItem) {
            $providerMeetingId = (string) $remoteItem['id'];
            $remoteMeetingIds[] = $providerMeetingId;

            DB::transaction(function () use ($account, $remoteItem, $providerMeetingId, &$syncedCount) {
                $existing = Meeting::where('business_id', $account->business_id)
                    ->where('provider', $account->provider)
                    ->where('provider_meeting_id', $providerMeetingId)
                    ->first();

                $meetingData = [
                    'business_id'         => $account->business_id,
                    'meeting_account_id'  => $account->id,
                    'provider'            => $account->provider,
                    'provider_meeting_id' => $providerMeetingId,
                    'provider_uuid'       => $remoteItem['uuid'] ?? null,
                    'topic'               => $remoteItem['topic'] ?? 'Untitled Meeting',
                    'agenda'              => $remoteItem['agenda'] ?? null,
                    'password'            => $remoteItem['password'] ?? null,
                    'timezone'            => $remoteItem['timezone'] ?? 'UTC',
                    'start_time'          => isset($remoteItem['start_time']) ? new \DateTimeImmutable($remoteItem['start_time']) : now(),
                    'duration'            => (int) ($remoteItem['duration'] ?? 30),
                    'join_url'            => $remoteItem['join_url'] ?? '',
                    'host_url'            => $remoteItem['start_url'] ?? null,
                    'status'              => 'scheduled',
                    'last_synced_at'      => now(),
                ];

                if ($existing) {
                    $existing->update($meetingData);
                    $meeting = $existing;
                } else {
                    $meeting = Meeting::create($meetingData);
                }

                $syncedCount++;
                event(new MeetingSynced($meeting));
            });
        }

        // Soft delete local scheduled meetings that were deleted remotely on provider
        if (!empty($remoteMeetingIds)) {
            Meeting::where('meeting_account_id', $account->id)
                ->where('status', 'scheduled')
                ->whereNotIn('provider_meeting_id', $remoteMeetingIds)
                ->delete();
        }

        $account->update(['last_synced_at' => now()]);

        return $syncedCount;
    }

    public function syncAllActiveAccounts(int|string|null $businessId = null): int
    {
        $query = MeetingAccount::where('status', 'active');
        if ($businessId) {
            $query->where('business_id', $businessId);
        }

        $accounts = $query->get();
        $totalSynced = 0;

        foreach ($accounts as $account) {
            try {
                $totalSynced += $this->syncAccountMeetings($account);
            } catch (\Throwable $e) {
                Log::error("Sync failed for meeting account [{$account->id}]: " . $e->getMessage());
            }
        }

        return $totalSynced;
    }
}
