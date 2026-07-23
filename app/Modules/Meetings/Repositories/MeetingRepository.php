<?php

namespace App\Modules\Meetings\Repositories;

use App\Modules\Meetings\Contracts\MeetingRepositoryInterface;
use App\Modules\Meetings\Models\Meeting;
use App\Modules\Meetings\Models\MeetingParticipant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MeetingRepository implements MeetingRepositoryInterface
{
    public function findById(int $id, int|string $businessId): ?Meeting
    {
        return Meeting::with(['account', 'participants', 'creator'])
            ->where('id', $id)
            ->where('business_id', $businessId)
            ->first();
    }

    public function findByProviderMeetingId(string $providerMeetingId, int|string $businessId): ?Meeting
    {
        return Meeting::with(['account', 'participants'])
            ->where('provider_meeting_id', $providerMeetingId)
            ->where('business_id', $businessId)
            ->first();
    }

    public function getPaginatedForBusiness(int|string $businessId, int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Meeting::with(['account', 'creator'])
            ->where('business_id', $businessId)
            ->latest('start_time');

        if (!empty($filters['provider'])) {
            $query->where('provider', $filters['provider']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('topic', 'like', $search)
                  ->orWhere('provider_meeting_id', 'like', $search);
            });
        }

        return $query->paginate($perPage);
    }

    public function create(array $data): Meeting
    {
        return Meeting::create($data);
    }

    public function update(Meeting $meeting, array $data): bool
    {
        return $meeting->update($data);
    }

    public function delete(Meeting $meeting): bool
    {
        return $meeting->delete(); // Soft delete
    }

    public function syncParticipants(Meeting $meeting, array $participantsData): void
    {
        // Delete-and-reinsert strategy for participants idempotency
        MeetingParticipant::where('meeting_id', $meeting->id)->delete();

        if (empty($participantsData)) {
            return;
        }

        $records = [];
        foreach ($participantsData as $p) {
            $records[] = [
                'meeting_id'        => $meeting->id,
                'name'              => $p['name'] ?? 'Guest',
                'email'             => $p['email'] ?? null,
                'role'              => $p['role'] ?? 'attendee',
                'attendance_status' => $p['attendance_status'] ?? 'invited',
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        MeetingParticipant::insert($records);
    }

    public function getUpcomingActive(int|string $businessId): Collection
    {
        return Meeting::where('business_id', $businessId)
            ->where('status', 'scheduled')
            ->where('start_time', '>=', now())
            ->orderBy('start_time', 'asc')
            ->get();
    }
}
