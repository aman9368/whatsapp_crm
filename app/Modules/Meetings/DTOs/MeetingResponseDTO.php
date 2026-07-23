<?php

namespace App\Modules\Meetings\DTOs;

use DateTimeInterface;

readonly class MeetingResponseDTO
{
    public function __construct(
        public string $providerMeetingId,
        public ?string $providerUuid,
        public string $topic,
        public ?string $agenda,
        public ?string $password,
        public string $joinUrl,
        public ?string $hostUrl,
        public DateTimeInterface $startTime,
        public int $duration,
        public string $timezone,
        public string $status,
        public bool $waitingRoom,
        public bool $hostVideo,
        public bool $participantVideo,
        public bool $joinBeforeHost,
        public array $rawProviderResponse = [],
    ) {}
}
