<?php

namespace App\Modules\Campaign\DTOs;

use DateTimeInterface;

/**
 * Data Transfer Object for campaign creation.
 *
 * Note: broadcastListIds are stored in campaign_broadcast_lists pivot.
 * Contact resolution happens at run-time via CampaignAudienceBuilder.
 */
readonly class CreateCampaignDTO
{
    public function __construct(
        public string $name,
        public int $templateId,
        public array $broadcastListIds,
        public ?string $description = null,
        public ?DateTimeInterface $scheduledAt = null,
        public int $businessId = 1,
        public int $createdBy = 1
    ) {}

    public static function fromRequest(array $data, int $userId = 1): self
    {
        return new self(
            name: $data['name'],
            templateId: (int) $data['template_id'],
            broadcastListIds: array_map('intval', $data['broadcast_list_ids'] ?? []),
            description: $data['description'] ?? null,
            scheduledAt: isset($data['scheduled_at']) ? new \DateTimeImmutable($data['scheduled_at']) : null,
            businessId: (int) ($data['business_id'] ?? 1),
            createdBy: $userId
        );
    }
}
