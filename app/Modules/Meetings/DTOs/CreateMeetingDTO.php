<?php

namespace App\Modules\Meetings\DTOs;

use DateTimeInterface;

readonly class CreateMeetingDTO
{
    public function __construct(
        public int|string $businessId,
        public int $meetingAccountId,
        public string $provider,
        public string $topic,
        public ?string $agenda = null,
        public ?string $description = null,
        public ?string $password = null,
        public string $timezone = 'UTC',
        public ?DateTimeInterface $startTime = null,
        public int $duration = 30,
        public string $type = 'scheduled',
        public bool $waitingRoom = true,
        public bool $hostVideo = true,
        public bool $participantVideo = true,
        public bool $joinBeforeHost = false,
        public bool $recordingEnabled = false,
        public array $participants = [],
        public ?int $createdBy = null,
    ) {}

    public static function fromRequest(array $data, int|string $businessId, ?int $userId = null): self
    {
        $startTime = isset($data['start_time']) ? new \DateTimeImmutable($data['start_time']) : new \DateTimeImmutable('+10 minutes');

        return new self(
            businessId: $businessId,
            meetingAccountId: (int) $data['meeting_account_id'],
            provider: strtolower($data['provider'] ?? 'zoom'),
            topic: (string) $data['topic'],
            agenda: isset($data['agenda']) ? (string) $data['agenda'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            password: isset($data['password']) ? (string) $data['password'] : null,
            timezone: $data['timezone'] ?? 'UTC',
            startTime: $startTime,
            duration: (int) ($data['duration'] ?? 30),
            type: $data['type'] ?? 'scheduled',
            waitingRoom: (bool) ($data['waiting_room'] ?? true),
            hostVideo: (bool) ($data['host_video'] ?? true),
            participantVideo: (bool) ($data['participant_video'] ?? true),
            joinBeforeHost: (bool) ($data['join_before_host'] ?? false),
            recordingEnabled: (bool) ($data['recording_enabled'] ?? false),
            participants: $data['participants'] ?? [],
            createdBy: $userId,
        );
    }
}
