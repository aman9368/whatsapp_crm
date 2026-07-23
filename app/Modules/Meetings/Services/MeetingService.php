<?php

namespace App\Modules\Meetings\Services;

use App\Modules\Meetings\Contracts\MeetingRepositoryInterface;
use App\Modules\Meetings\Contracts\MeetingAccountRepositoryInterface;
use App\Modules\Meetings\DTOs\CreateMeetingDTO;
use App\Modules\Meetings\DTOs\UpdateMeetingDTO;
use App\Modules\Meetings\Models\Meeting;
use App\Modules\Meetings\Models\MeetingLog;
use App\Modules\Meetings\Exceptions\MeetingNotFoundException;
use App\Modules\Meetings\Events\MeetingCreated;
use App\Modules\Meetings\Events\MeetingUpdated;
use App\Modules\Meetings\Events\MeetingCancelled;
use App\Modules\Meetings\Events\MeetingDeleted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MeetingService
{
    public function __construct(
        protected ProviderResolver $resolver,
        protected OAuthService $oauthService,
        protected MeetingRepositoryInterface $meetingRepo,
        protected MeetingAccountRepositoryInterface $accountRepo
    ) {}

    /**
     * Create a meeting atomically (Provider API -> DB -> Participants -> Commit or Rollback).
     */
    public function createMeeting(CreateMeetingDTO $dto): Meeting
    {
        $account = $this->accountRepo->findById($dto->meetingAccountId, $dto->businessId);

        if (!$account || $account->status !== 'active') {
            throw new \InvalidArgumentException("Active meeting account not found for ID [{$dto->meetingAccountId}].");
        }

        // Ensure token freshness
        $account = $this->oauthService->refreshTokenIfNeeded($account);
        $providerInstance = $this->resolver->resolve($dto->provider);

        $startTime = microtime(true);
        $providerResponse = null;

        try {
            // 1. Call External Provider API
            $providerResponse = $providerInstance->createMeeting($account, $dto);

            // 2. Begin Atomic Database Transaction
            return DB::transaction(function () use ($dto, $account, $providerResponse, $startTime) {
                $meeting = $this->meetingRepo->create([
                    'business_id'         => $dto->businessId,
                    'meeting_account_id'  => $account->id,
                    'provider'            => $dto->provider,
                    'provider_meeting_id' => $providerResponse->providerMeetingId,
                    'provider_uuid'       => $providerResponse->providerUuid,
                    'topic'               => $providerResponse->topic,
                    'agenda'              => $providerResponse->agenda,
                    'description'         => $dto->description,
                    'password'            => $providerResponse->password,
                    'timezone'            => $providerResponse->timezone,
                    'start_time'          => $providerResponse->startTime,
                    'duration'            => $providerResponse->duration,
                    'type'                => $dto->type,
                    'join_url'            => $providerResponse->joinUrl,
                    'host_url'            => $providerResponse->hostUrl,
                    'waiting_room'        => $providerResponse->waitingRoom,
                    'host_video'          => $providerResponse->hostVideo,
                    'participant_video'   => $providerResponse->participantVideo,
                    'join_before_host'    => $providerResponse->joinBeforeHost,
                    'recording_enabled'   => $dto->recordingEnabled,
                    'status'              => 'scheduled',
                    'created_by'          => $dto->createdBy,
                    'last_synced_at'      => now(),
                ]);

                // 3. Store Participants
                if (!empty($dto->participants)) {
                    $this->meetingRepo->syncParticipants($meeting, $dto->participants);
                }

                // 4. Log Action
                $durationMs = (int) round((microtime(true) - $startTime) * 1000);
                MeetingLog::create([
                    'meeting_id'  => $meeting->id,
                    'business_id' => $dto->businessId,
                    'provider'    => $dto->provider,
                    'action'      => 'create_meeting',
                    'request'     => ['topic' => $dto->topic, 'start_time' => $dto->startTime?->format('c')],
                    'response'    => ['provider_meeting_id' => $providerResponse->providerMeetingId],
                    'status_code' => 201,
                    'duration_ms' => $durationMs,
                ]);

                // 5. Fire Event
                event(new MeetingCreated($meeting));

                return $meeting;
            });

        } catch (\Throwable $e) {
            // Rollback Compensation Strategy: If DB insertion fails after API success, clean up remote meeting
            if ($providerResponse && isset($providerResponse->providerMeetingId)) {
                try {
                    $providerInstance->deleteMeeting($account, $providerResponse->providerMeetingId);
                } catch (\Throwable $rollbackEx) {
                    Log::error("Compensation failure: could not delete orphaned remote meeting: " . $rollbackEx->getMessage());
                }
            }

            Log::error("Failed to create meeting: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update an existing meeting.
     */
    public function updateMeeting(int $id, int|string $businessId, UpdateMeetingDTO $dto): Meeting
    {
        $meeting = $this->meetingRepo->findById($id, $businessId);
        if (!$meeting) {
            throw MeetingNotFoundException::forId($id);
        }

        $account = $this->oauthService->refreshTokenIfNeeded($meeting->account);
        $providerInstance = $this->resolver->resolve($meeting->provider);

        // 1. Call Provider API
        $providerResponse = $providerInstance->updateMeeting($account, $meeting->provider_meeting_id, $dto);

        // 2. Update Local DB Transactionally
        return DB::transaction(function () use ($meeting, $dto, $providerResponse) {
            $updateData = array_filter([
                'topic'             => $providerResponse->topic,
                'agenda'            => $providerResponse->agenda,
                'password'          => $providerResponse->password,
                'start_time'        => $providerResponse->startTime,
                'duration'          => $providerResponse->duration,
                'timezone'          => $providerResponse->timezone,
                'waiting_room'      => $providerResponse->waitingRoom,
                'host_video'        => $providerResponse->hostVideo,
                'participant_video' => $providerResponse->participantVideo,
                'join_before_host'  => $providerResponse->joinBeforeHost,
                'updated_by'        => $dto->updatedBy,
                'last_synced_at'    => now(),
            ], fn ($v) => $v !== null);

            $this->meetingRepo->update($meeting, $updateData);

            $meeting->refresh();
            event(new MeetingUpdated($meeting));

            return $meeting;
        });
    }

    /**
     * Delete a meeting.
     */
    public function deleteMeeting(int $id, int|string $businessId): bool
    {
        $meeting = $this->meetingRepo->findById($id, $businessId);
        if (!$meeting) {
            throw MeetingNotFoundException::forId($id);
        }

        $account = $this->oauthService->refreshTokenIfNeeded($meeting->account);
        $providerInstance = $this->resolver->resolve($meeting->provider);

        // 1. Delete on Provider (gracefully handle if already removed on provider)
        try {
            $providerInstance->deleteMeeting($account, $meeting->provider_meeting_id);
        } catch (\Throwable $e) {
            Log::warning("Remote provider deletion warning for meeting [{$id}]: " . $e->getMessage());
        }

        // 2. Soft Delete in local DB
        return DB::transaction(function () use ($meeting) {
            $this->meetingRepo->delete($meeting);

            MeetingLog::create([
                'meeting_id'  => $meeting->id,
                'business_id' => $meeting->business_id,
                'provider'    => $meeting->provider,
                'action'      => 'delete_meeting',
                'status_code' => 200,
            ]);

            event(new MeetingDeleted($meeting->id, $meeting->business_id));

            return true;
        });
    }

    /**
     * Cancel a meeting.
     */
    public function cancelMeeting(int $id, int|string $businessId): bool
    {
        $meeting = $this->meetingRepo->findById($id, $businessId);
        if (!$meeting) {
            throw MeetingNotFoundException::forId($id);
        }

        $account = $this->oauthService->refreshTokenIfNeeded($meeting->account);
        $providerInstance = $this->resolver->resolve($meeting->provider);

        // 1. Cancel on Provider
        $providerInstance->cancelMeeting($account, $meeting->provider_meeting_id);

        // 2. Update status in local DB
        return DB::transaction(function () use ($meeting) {
            $this->meetingRepo->update($meeting, [
                'status'         => 'cancelled',
                'last_synced_at' => now(),
            ]);

            event(new MeetingCancelled($meeting));

            return true;
        });
    }
}
