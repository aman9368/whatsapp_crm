<?php

namespace App\Modules\Meetings\Contracts;

use App\Modules\Meetings\Models\MeetingAccount;
use Illuminate\Database\Eloquent\Collection;

interface MeetingAccountRepositoryInterface
{
    public function findById(int $id, int|string $businessId): ?MeetingAccount;

    public function findByProviderAccountId(string $provider, string $providerAccountId): ?MeetingAccount;

    public function getActiveAccountsForBusiness(int|string $businessId, ?string $provider = null): Collection;

    public function createOrUpdate(array $attributes, array $values): MeetingAccount;

    public function updateStatus(MeetingAccount $account, string $status): bool;

    public function updateTokens(MeetingAccount $account, string $accessToken, ?string $refreshToken = null, ?int $expiresInSeconds = null): bool;
}
