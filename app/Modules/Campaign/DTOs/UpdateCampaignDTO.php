<?php

namespace App\Modules\Campaign\DTOs;

use DateTimeInterface;

/**
 * Data Transfer Object for campaign updates.
 * broadcastListIds replaces contactIds — resolution is deferred to run-time.
 */
readonly class UpdateCampaignDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $description = null,
        public ?int $templateId = null,
        public ?array $broadcastListIds = null,
        public ?DateTimeInterface $scheduledAt = null
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            templateId: isset($data['template_id']) ? (int) $data['template_id'] : null,
            broadcastListIds: isset($data['broadcast_list_ids'])
                ? array_map('intval', $data['broadcast_list_ids'])
                : null,
            scheduledAt: isset($data['scheduled_at']) ? new \DateTimeImmutable($data['scheduled_at']) : null
        );
    }
}
