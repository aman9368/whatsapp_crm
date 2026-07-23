<?php

namespace App\Modules\Meetings\Contracts;

use App\Modules\Meetings\Models\Meeting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MeetingRepositoryInterface
{
    public function findById(int $id, int|string $businessId): ?Meeting;

    public function findByProviderMeetingId(string $providerMeetingId, int|string $businessId): ?Meeting;

    public function getPaginatedForBusiness(int|string $businessId, int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function create(array $data): Meeting;

    public function update(Meeting $meeting, array $data): bool;

    public function delete(Meeting $meeting): bool;

    public function syncParticipants(Meeting $meeting, array $participantsData): void;

    public function getUpcomingActive(int|string $businessId): Collection;
}
