<?php

namespace App\Modules\Meetings\DTOs;

use DateTimeInterface;

readonly class UpdateMeetingDTO
{
    public function __construct(
        public ?string $topic = null,
        public ?string $agenda = null,
        public ?string $description = null,
        public ?string $password = null,
        public ?string $timezone = null,
        public ?DateTimeInterface $startTime = null,
        public ?int $duration = null,
        public ?bool $waitingRoom = null,
        public ?bool $hostVideo = null,
        public ?bool $participantVideo = null,
        public ?bool $joinBeforeHost = null,
        public ?bool $recordingEnabled = null,
        public ?string $status = null,
        public ?int $updatedBy = null,
    ) {}

    public static function fromRequest(array $data, ?int $userId = null): self
    {
        $startTime = isset($data['start_time']) ? new \DateTimeImmutable($data['start_time']) : null;

        return new self(
            topic: isset($data['topic']) ? (string) $data['topic'] : null,
            agenda: isset($data['agenda']) ? (string) $data['agenda'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            password: isset($data['password']) ? (string) $data['password'] : null,
            timezone: isset($data['timezone']) ? (string) $data['timezone'] : null,
            startTime: $startTime,
            duration: isset($data['duration']) ? (int) $data['duration'] : null,
            waitingRoom: isset($data['waiting_room']) ? (bool) $data['waiting_room'] : null,
            hostVideo: isset($data['host_video']) ? (bool) $data['host_video'] : null,
            participantVideo: isset($data['participant_video']) ? (bool) $data['participant_video'] : null,
            joinBeforeHost: isset($data['join_before_host']) ? (bool) $data['join_before_host'] : null,
            recordingEnabled: isset($data['recording_enabled']) ? (bool) $data['recording_enabled'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            updatedBy: $userId,
        );
    }
}
