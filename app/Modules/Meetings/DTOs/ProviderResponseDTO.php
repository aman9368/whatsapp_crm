<?php

namespace App\Modules\Meetings\DTOs;

readonly class ProviderResponseDTO
{
    public function __construct(
        public bool $success,
        public int $statusCode,
        public array $data = [],
        public ?string $errorMessage = null,
        public int $durationMs = 0,
    ) {}
}
