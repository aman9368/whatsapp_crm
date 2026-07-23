<?php

namespace App\Modules\Meetings\DTOs;

readonly class ParticipantDTO
{
    public function __construct(
        public string $name,
        public ?string $email = null,
        public string $role = 'attendee',
        public ?string $attendanceStatus = 'invited',
    ) {}
}
