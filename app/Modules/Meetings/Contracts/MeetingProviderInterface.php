<?php

namespace App\Modules\Meetings\Contracts;

use App\Modules\Meetings\DTOs\CreateMeetingDTO;
use App\Modules\Meetings\DTOs\UpdateMeetingDTO;
use App\Modules\Meetings\DTOs\MeetingResponseDTO;
use App\Modules\Meetings\DTOs\OAuthTokenDTO;
use App\Modules\Meetings\Models\MeetingAccount;

interface MeetingProviderInterface
{
    /**
     * Get the string name identifier of the provider.
     */
    public function getProviderName(): string;

    /**
     * Exchange OAuth code for tokens.
     */
    public function connect(string $code, string $redirectUri): OAuthTokenDTO;

    /**
     * Disconnect/Revoke provider account.
     */
    public function disconnect(MeetingAccount $account): bool;

    /**
     * Refresh an expired OAuth access token.
     */
    public function refreshToken(MeetingAccount $account): OAuthTokenDTO;

    /**
     * Create a meeting on provider infrastructure.
     */
    public function createMeeting(MeetingAccount $account, CreateMeetingDTO $dto): MeetingResponseDTO;

    /**
     * Update a meeting on provider infrastructure.
     */
    public function updateMeeting(MeetingAccount $account, string $providerMeetingId, UpdateMeetingDTO $dto): MeetingResponseDTO;

    /**
     * Permanently delete a meeting from provider infrastructure.
     */
    public function deleteMeeting(MeetingAccount $account, string $providerMeetingId): bool;

    /**
     * Cancel an existing meeting on provider.
     */
    public function cancelMeeting(MeetingAccount $account, string $providerMeetingId): bool;

    /**
     * Get single meeting details from provider.
     */
    public function getMeeting(MeetingAccount $account, string $providerMeetingId): MeetingResponseDTO;

    /**
     * List meetings from provider API.
     */
    public function listMeetings(MeetingAccount $account, array $params = []): array;

    /**
     * Synchronize meeting state from provider API.
     */
    public function syncMeetings(MeetingAccount $account): array;
}
