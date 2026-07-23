<?php

namespace App\Modules\Campaign\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Campaign\DTOs\CreateCampaignDTO;
use App\Modules\Campaign\DTOs\UpdateCampaignDTO;
use App\Modules\Campaign\Http\Requests\CreateCampaignRequest;
use App\Modules\Campaign\Http\Requests\SendTestMessageRequest;
use App\Modules\Campaign\Http\Requests\UpdateCampaignRequest;
use App\Modules\Campaign\Http\Resources\CampaignProgressResource;
use App\Modules\Campaign\Http\Resources\CampaignResource;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Services\CampaignDispatchService;
use App\Modules\Campaign\Services\CampaignService;
use App\Modules\Campaign\Services\CampaignStatisticsService;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use App\Modules\WhatsApp\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CampaignController extends Controller
{
    public function __construct(
        protected CampaignService $campaignService,
        protected CampaignDispatchService $dispatchService,
        protected CampaignStatisticsService $statisticsService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Campaign::with('template')->latest();

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->query('search') . '%');
        }

        return CampaignResource::collection($query->paginate($request->query('per_page', 15)));
    }

    public function store(CreateCampaignRequest $request): JsonResponse
    {
        $dto = CreateCampaignDTO::fromRequest($request->validated(), $request->user()?->id ?? 1);
        $campaign = $this->campaignService->createCampaign($dto);

        return response()->json([
            'message' => 'Campaign created successfully.',
            'data' => new CampaignResource($campaign->load('template')),
        ], 201);
    }

    public function show(Campaign $campaign): JsonResponse
    {
        return response()->json([
            'data' => new CampaignResource($campaign->load(['template', 'logs'])),
        ]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): JsonResponse
    {
        $dto = UpdateCampaignDTO::fromRequest($request->validated());
        $updated = $this->campaignService->updateCampaign($campaign, $dto);

        return response()->json([
            'message' => 'Campaign updated successfully.',
            'data' => new CampaignResource($updated->load('template')),
        ]);
    }

    public function destroy(Campaign $campaign): JsonResponse
    {
        $this->campaignService->deleteCampaign($campaign);

        return response()->json([
            'message' => 'Campaign deleted successfully.',
        ]);
    }

    public function duplicate(Request $request, Campaign $campaign): JsonResponse
    {
        $duplicated = $this->campaignService->duplicateCampaign($campaign, $request->user()?->id ?? 1);

        return response()->json([
            'message' => 'Campaign duplicated successfully.',
            'data' => new CampaignResource($duplicated->load('template')),
        ], 201);
    }

    public function run(Campaign $campaign): JsonResponse
    {
        $this->dispatchService->runCampaign($campaign);

        return response()->json([
            'message' => 'Campaign execution initiated successfully.',
            'data' => new CampaignResource($campaign->fresh('template')),
        ]);
    }

    public function pause(Campaign $campaign): JsonResponse
    {
        $paused = $this->campaignService->pauseCampaign($campaign);

        return response()->json([
            'message' => 'Campaign paused successfully.',
            'data' => new CampaignResource($paused),
        ]);
    }

    public function resume(Campaign $campaign): JsonResponse
    {
        $resumed = $this->campaignService->resumeCampaign($campaign);
        $this->dispatchService->runCampaign($resumed);

        return response()->json([
            'message' => 'Campaign resumed successfully.',
            'data' => new CampaignResource($resumed),
        ]);
    }

    public function cancel(Campaign $campaign): JsonResponse
    {
        $cancelled = $this->campaignService->cancelCampaign($campaign);

        return response()->json([
            'message' => 'Campaign cancelled successfully.',
            'data' => new CampaignResource($cancelled),
        ]);
    }

    public function progress(Campaign $campaign): JsonResponse
    {
        $stats = $this->statisticsService->getStatistics($campaign);

        return response()->json([
            'data' => new CampaignProgressResource($stats),
        ]);
    }

    public function preview(Campaign $campaign): JsonResponse
    {
        $template = $campaign->template;

        return response()->json([
            'data' => [
                'campaign_id' => $campaign->id,
                'campaign_name' => $campaign->name,
                'total_contacts' => $campaign->total_contacts,
                'template' => $template ? [
                    'id' => $template->id,
                    'name' => $template->name,
                    'language' => $template->language ?? 'en_US',
                    'status' => $template->status,
                    'components' => $template->components ?? [],
                ] : null,
            ],
        ]);
    }

    public function sendTest(SendTestMessageRequest $request, WhatsAppService $whatsAppService): JsonResponse
    {
        /** @var WhatsAppTemplate $template */
        $template = WhatsAppTemplate::findOrFail($request->validated('template_id'));

        $response = $whatsAppService->sendTemplateMessage(
            $request->validated('phone'),
            $template->name,
            $template->language ?? 'en_US'
        );

        return response()->json([
            'message' => 'Test message request dispatched.',
            'meta_response' => $response,
        ]);
    }
}
