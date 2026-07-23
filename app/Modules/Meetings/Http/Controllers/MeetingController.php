<?php

namespace App\Modules\Meetings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Meetings\Services\MeetingService;
use App\Modules\Meetings\Services\SyncService;
use App\Modules\Meetings\Contracts\MeetingRepositoryInterface;
use App\Modules\Meetings\Contracts\MeetingAccountRepositoryInterface;
use App\Modules\Meetings\DTOs\CreateMeetingDTO;
use App\Modules\Meetings\DTOs\UpdateMeetingDTO;
use App\Modules\Meetings\Http\Requests\StoreMeetingRequest;
use App\Modules\Meetings\Http\Requests\UpdateMeetingRequest;
use App\Modules\Meetings\Http\Resources\MeetingResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MeetingController extends Controller
{
    public function __construct(
        protected MeetingService $meetingService,
        protected SyncService $syncService,
        protected MeetingRepositoryInterface $meetingRepo,
        protected MeetingAccountRepositoryInterface $accountRepo
    ) {}

    // ==========================================
    // Web Blade Controllers
    // ==========================================

    public function index(Request $request)
    {
        $businessId = $request->user()->business_id ?? 1;
        $meetings = $this->meetingRepo->getPaginatedForBusiness($businessId, 15, $request->only(['provider', 'status', 'search']));
        $accounts = $this->accountRepo->getActiveAccountsForBusiness($businessId);

        return view('meetings.index', compact('meetings', 'accounts'));
    }

    public function create(Request $request)
    {
        $businessId = $request->user()->business_id ?? 1;
        $accounts = $this->accountRepo->getActiveAccountsForBusiness($businessId);

        return view('meetings.create', compact('accounts'));
    }

    public function store(StoreMeetingRequest $request)
    {
        $businessId = $request->user()->business_id ?? 1;
        $dto = CreateMeetingDTO::fromRequest($request->validated(), $businessId, $request->user()?->id);

        $meeting = $this->meetingService->createMeeting($dto);

        return redirect()->route('meetings.show', $meeting->id)
            ->with('status', 'Meeting scheduled successfully!');
    }

    public function show(Request $request, int $id)
    {
        $businessId = $request->user()->business_id ?? 1;
        $meeting = $this->meetingRepo->findById($id, $businessId);

        if (!$meeting) {
            abort(404, 'Meeting not found');
        }

        return view('meetings.show', compact('meeting'));
    }

    public function edit(Request $request, int $id)
    {
        $businessId = $request->user()->business_id ?? 1;
        $meeting = $this->meetingRepo->findById($id, $businessId);

        if (!$meeting) {
            abort(404, 'Meeting not found');
        }

        return view('meetings.edit', compact('meeting'));
    }

    public function update(UpdateMeetingRequest $request, int $id)
    {
        $businessId = $request->user()->business_id ?? 1;
        $dto = UpdateMeetingDTO::fromRequest($request->validated(), $request->user()?->id);

        $meeting = $this->meetingService->updateMeeting($id, $businessId, $dto);

        return redirect()->route('meetings.show', $meeting->id)
            ->with('status', 'Meeting updated successfully!');
    }

    public function destroy(Request $request, int $id)
    {
        $businessId = $request->user()->business_id ?? 1;
        $this->meetingService->deleteMeeting($id, $businessId);

        return redirect()->route('meetings.index')
            ->with('status', 'Meeting deleted successfully.');
    }

    public function cancel(Request $request, int $id)
    {
        $businessId = $request->user()->business_id ?? 1;
        $this->meetingService->cancelMeeting($id, $businessId);

        return back()->with('status', 'Meeting cancelled.');
    }

    public function sync(Request $request)
    {
        $businessId = $request->user()->business_id ?? 1;
        $count = $this->syncService->syncAllActiveAccounts($businessId);

        return back()->with('status', "Successfully synced {$count} meetings.");
    }

    // ==========================================
    // REST API Controllers
    // ==========================================

    public function apiIndex(Request $request): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $meetings = $this->meetingRepo->getPaginatedForBusiness($businessId, (int) $request->get('per_page', 15), $request->all());

        return MeetingResource::collection($meetings)->response();
    }

    public function apiStore(StoreMeetingRequest $request): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $dto = CreateMeetingDTO::fromRequest($request->validated(), $businessId, $request->user()?->id);

        $meeting = $this->meetingService->createMeeting($dto);

        return (new MeetingResource($meeting))
            ->response()
            ->setStatusCode(201);
    }

    public function apiShow(Request $request, int $id): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $meeting = $this->meetingRepo->findById($id, $businessId);

        if (!$meeting) {
            return response()->json(['message' => 'Meeting not found'], 404);
        }

        return (new MeetingResource($meeting))->response();
    }

    public function apiUpdate(UpdateMeetingRequest $request, int $id): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $dto = UpdateMeetingDTO::fromRequest($request->validated(), $request->user()?->id);

        $meeting = $this->meetingService->updateMeeting($id, $businessId, $dto);

        return (new MeetingResource($meeting))->response();
    }

    public function apiDestroy(Request $request, int $id): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $this->meetingService->deleteMeeting($id, $businessId);

        return response()->json(['message' => 'Meeting deleted successfully']);
    }

    public function apiCancel(Request $request, int $id): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $this->meetingService->cancelMeeting($id, $businessId);

        return response()->json(['message' => 'Meeting cancelled successfully']);
    }

    public function apiSync(Request $request): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;
        $count = $this->syncService->syncAllActiveAccounts($businessId);

        return response()->json(['message' => "Synced {$count} meetings", 'synced_count' => $count]);
    }
}
