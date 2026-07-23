<?php

namespace App\Modules\Meetings\DTOs;

use DateTimeInterface;

readonly class OAuthTokenDTO
{
    public function __construct(
        public string $providerAccountId,
        public string $email,
        public ?string $displayName,
        public string $accessToken,
        public ?string $refreshToken,
        public int $expiresInSeconds,
        public ?DateTimeInterface $expiresAt = null,
        public array $rawTokenPayload = [],
    ) {}

    public function getCalculatedExpiresAt(): DateTimeInterface
    {
        if ($this->expiresAt) {
            return $this->expiresAt;
        }

        return new \DateTimeImmutable("+{$this->expiresInSeconds} seconds");
    }
}
