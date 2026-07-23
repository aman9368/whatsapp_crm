<?php

namespace App\Modules\Meetings\Repositories;

use App\Modules\Meetings\Contracts\MeetingAccountRepositoryInterface;
use App\Modules\Meetings\Models\MeetingAccount;
use Illuminate\Database\Eloquent\Collection;

class MeetingAccountRepository implements MeetingAccountRepositoryInterface
{
    public function findById(int $id, int|string $businessId): ?MeetingAccount
    {
        return MeetingAccount::where('id', $id)
            ->where('business_id', $businessId)
            ->first();
    }

    public function findByProviderAccountId(string $provider, string $providerAccountId): ?MeetingAccount
    {
        return MeetingAccount::where('provider', $provider)
            ->where('provider_account_id', $providerAccountId)
            ->first();
    }

    public function getActiveAccountsForBusiness(int|string $businessId, ?string $provider = null): Collection
    {
        $query = MeetingAccount::where('business_id', $businessId)
            ->where('status', 'active');

        if ($provider) {
            $query->where('provider', $provider);
        }

        return $query->get();
    }

    public function createOrUpdate(array $attributes, array $values): MeetingAccount
    {
        return MeetingAccount::updateOrCreate($attributes, $values);
    }

    public function updateStatus(MeetingAccount $account, string $status): bool
    {
        return $account->update(['status' => $status]);
    }

    public function updateTokens(MeetingAccount $account, string $accessToken, ?string $refreshToken = null, ?int $expiresInSeconds = null): bool
    {
        $values = [
            'access_token' => $accessToken,
            'status'       => 'active',
        ];

        if ($refreshToken) {
            $values['refresh_token'] = $refreshToken;
        }

        if ($expiresInSeconds) {
            $values['token_expires_at'] = now()->addSeconds($expiresInSeconds);
        }

        return $account->update($values);
    }
}
