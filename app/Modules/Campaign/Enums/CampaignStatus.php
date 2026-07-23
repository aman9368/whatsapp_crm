<?php

namespace App\Modules\Campaign\Enums;

enum CampaignStatus: string
{
    case DRAFT             = 'draft';
    case SCHEDULED         = 'scheduled';
    case BUILDING_AUDIENCE = 'building_audience'; // SQL DISTINCT INSERT in progress
    case RUNNING           = 'running';
    case PAUSED            = 'paused';
    case COMPLETED         = 'completed';
    case CANCELLED         = 'cancelled';
    case FAILED            = 'failed';

    public function isEndState(): bool
    {
        return in_array($this, [self::COMPLETED, self::CANCELLED, self::FAILED], true);
    }

    public function canTransitionTo(self $target): bool
    {
        return match ($this) {
            self::DRAFT             => in_array($target, [self::SCHEDULED, self::BUILDING_AUDIENCE, self::CANCELLED], true),
            self::SCHEDULED         => in_array($target, [self::BUILDING_AUDIENCE, self::PAUSED, self::CANCELLED], true),
            self::BUILDING_AUDIENCE => in_array($target, [self::RUNNING, self::FAILED, self::CANCELLED], true),
            self::RUNNING           => in_array($target, [self::PAUSED, self::COMPLETED, self::CANCELLED, self::FAILED], true),
            self::PAUSED            => in_array($target, [self::BUILDING_AUDIENCE, self::RUNNING, self::CANCELLED], true),
            self::COMPLETED, self::CANCELLED, self::FAILED => false,
        };
    }
}
