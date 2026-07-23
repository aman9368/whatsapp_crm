<?php

namespace App\Modules\Meetings\Providers\Zoom;

use App\Modules\Meetings\Contracts\MeetingProviderInterface;
use App\Modules\Meetings\DTOs\CreateMeetingDTO;
use App\Modules\Meetings\DTOs\UpdateMeetingDTO;
use App\Modules\Meetings\DTOs\MeetingResponseDTO;
use App\Modules\Meetings\DTOs\OAuthTokenDTO;
use App\Modules\Meetings\Models\MeetingAccount;
use App\Modules\Meetings\Exceptions\ZoomApiException;

class ZoomProvider implements MeetingProviderInterface
{
    protected ZoomClient $client;

    public function __construct(?ZoomClient $client = null)
    {
        $this->client = $client ?? new ZoomClient();
    }

    public function getProviderName(): string
    {
        return 'zoom';
    }

    public function connect(string $code, string $redirectUri): OAuthTokenDTO
    {
        $tokenData = $this->client->exchangeCode($code, $redirectUri);
        $userProfile = $this->client->getUserProfile($tokenData['access_token']);

        return new OAuthTokenDTO(
            providerAccountId: $userProfile['id'] ?? $tokenData['user_id'] ?? 'zoom_' . time(),
            email: $userProfile['email'] ?? 'zoom_user@example.com',
            displayName: ($userProfile['first_name'] ?? '') . ' ' . ($userProfile['last_name'] ?? ''),
            accessToken: $tokenData['access_token'],
            refreshToken: $tokenData['refresh_token'] ?? null,
            expiresInSeconds: $tokenData['expires_in'] ?? 3600,
            rawTokenPayload: $tokenData
        );
    }

    public function connectServerToServer(): OAuthTokenDTO
    {
        $tokenData = $this->client->getAccountCredentialsToken();
        $userProfile = [];
        try {
            $userProfile = $this->client->getUserProfile($tokenData['access_token']);
        } catch (\Throwable $e) {
            // Server-to-server token may restricted for /users/me if not granted user:read:admin
        }

        $accountId = config('meetings.providers.zoom.account_id', 'zoom_' . time());
        $email = $userProfile['email'] ?? 'zoom_admin@account.zoom';
        $displayName = trim(($userProfile['first_name'] ?? 'Zoom') . ' ' . ($userProfile['last_name'] ?? 'Server-to-Server'));

        return new OAuthTokenDTO(
            providerAccountId: $userProfile['id'] ?? $accountId,
            email: $email,
            displayName: $displayName,
            accessToken: $tokenData['access_token'],
            refreshToken: null,
            expiresInSeconds: $tokenData['expires_in'] ?? 3600,
            rawTokenPayload: $tokenData
        );
    }

    public function disconnect(MeetingAccount $account): bool
    {
        // Zoom token revocation optional; mark local status as disconnected
        return true;
    }

    public function refreshToken(MeetingAccount $account): OAuthTokenDTO
    {
        if (!$account->refresh_token) {
            return $this->connectServerToServer();
        }

        $tokenData = $this->client->refreshToken($account->refresh_token);

        return new OAuthTokenDTO(
            providerAccountId: $account->provider_account_id,
            email: $account->email,
            displayName: $account->display_name,
            accessToken: $tokenData['access_token'],
            refreshToken: $tokenData['refresh_token'] ?? $account->refresh_token,
            expiresInSeconds: $tokenData['expires_in'] ?? 3600,
            rawTokenPayload: $tokenData
        );
    }

    public function createMeeting(MeetingAccount $account, CreateMeetingDTO $dto): MeetingResponseDTO
    {
        $payload = [
            'topic'      => $dto->topic,
            'type'       => $dto->type === 'instant' ? 1 : 2, // 2 = Scheduled meeting
            'start_time' => $dto->startTime ? $dto->startTime->format('Y-m-d\TH:i:s\Z') : now()->format('Y-m-d\TH:i:s\Z'),
            'duration'   => $dto->duration,
            'timezone'   => $dto->timezone,
            'password'   => $dto->password,
            'agenda'     => $dto->agenda ?? $dto->description,
            'settings'   => [
                'host_video'        => $dto->hostVideo,
                'participant_video' => $dto->participantVideo,
                'join_before_host'  => $dto->joinBeforeHost,
                'waiting_room'      => $dto->waitingRoom,
                'auto_recording'    => $dto->recordingEnabled ? 'cloud' : 'none',
            ],
        ];

        $res = $this->client->post("/users/me/meetings", $account->access_token, $payload);

        return new MeetingResponseDTO(
            providerMeetingId: (string) $res['id'],
            providerUuid: $res['uuid'] ?? null,
            topic: $res['topic'] ?? $dto->topic,
            agenda: $res['agenda'] ?? $dto->agenda,
            password: $res['password'] ?? $dto->password,
            joinUrl: $res['join_url'],
            hostUrl: $res['start_url'] ?? null,
            startTime: new \DateTimeImmutable($res['start_time'] ?? 'now'),
            duration: (int) ($res['duration'] ?? $dto->duration),
            timezone: $res['timezone'] ?? $dto->timezone,
            status: 'scheduled',
            waitingRoom: $res['settings']['waiting_room'] ?? $dto->waitingRoom,
            hostVideo: $res['settings']['host_video'] ?? $dto->hostVideo,
            participantVideo: $res['settings']['participant_video'] ?? $dto->participantVideo,
            joinBeforeHost: $res['settings']['join_before_host'] ?? $dto->joinBeforeHost,
            rawProviderResponse: $res
        );
    }

    public function updateMeeting(MeetingAccount $account, string $providerMeetingId, UpdateMeetingDTO $dto): MeetingResponseDTO
    {
        $payload = [];

        if ($dto->topic !== null) $payload['topic'] = $dto->topic;
        if ($dto->agenda !== null) $payload['agenda'] = $dto->agenda;
        if ($dto->startTime !== null) $payload['start_time'] = $dto->startTime->format('Y-m-d\TH:i:s\Z');
        if ($dto->duration !== null) $payload['duration'] = $dto->duration;
        if ($dto->timezone !== null) $payload['timezone'] = $dto->timezone;
        if ($dto->password !== null) $payload['password'] = $dto->password;

        if ($dto->waitingRoom !== null || $dto->hostVideo !== null || $dto->participantVideo !== null || $dto->joinBeforeHost !== null) {
            $payload['settings'] = [];
            if ($dto->waitingRoom !== null) $payload['settings']['waiting_room'] = $dto->waitingRoom;
            if ($dto->hostVideo !== null) $payload['settings']['host_video'] = $dto->hostVideo;
            if ($dto->participantVideo !== null) $payload['settings']['participant_video'] = $dto->participantVideo;
            if ($dto->joinBeforeHost !== null) $payload['settings']['join_before_host'] = $dto->joinBeforeHost;
        }

        $this->client->patch("/meetings/{$providerMeetingId}", $account->access_token, $payload);

        return $this->getMeeting($account, $providerMeetingId);
    }

    public function deleteMeeting(MeetingAccount $account, string $providerMeetingId): bool
    {
        try {
            $this->client->delete("/meetings/{$providerMeetingId}", $account->access_token);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function cancelMeeting(MeetingAccount $account, string $providerMeetingId): bool
    {
        // On Zoom, cancelling is performed via deleting or updating status
        return $this->deleteMeeting($account, $providerMeetingId);
    }

    public function getMeeting(MeetingAccount $account, string $providerMeetingId): MeetingResponseDTO
    {
        $res = $this->client->get("/meetings/{$providerMeetingId}", $account->access_token);

        return new MeetingResponseDTO(
            providerMeetingId: (string) $res['id'],
            providerUuid: $res['uuid'] ?? null,
            topic: $res['topic'] ?? '',
            agenda: $res['agenda'] ?? null,
            password: $res['password'] ?? null,
            joinUrl: $res['join_url'] ?? '',
            hostUrl: $res['start_url'] ?? null,
            startTime: new \DateTimeImmutable($res['start_time'] ?? 'now'),
            duration: (int) ($res['duration'] ?? 30),
            timezone: $res['timezone'] ?? 'UTC',
            status: $res['status'] ?? 'scheduled',
            waitingRoom: $res['settings']['waiting_room'] ?? true,
            hostVideo: $res['settings']['host_video'] ?? true,
            participantVideo: $res['settings']['participant_video'] ?? true,
            joinBeforeHost: $res['settings']['join_before_host'] ?? false,
            rawProviderResponse: $res
        );
    }

    public function listMeetings(MeetingAccount $account, array $params = []): array
    {
        $res = $this->client->get("/users/me/meetings", $account->access_token, [
            'type'      => 'scheduled',
            'page_size' => $params['page_size'] ?? 100,
        ]);

        return $res['meetings'] ?? [];
    }

    public function syncMeetings(MeetingAccount $account): array
    {
        return $this->listMeetings($account);
    }
}
