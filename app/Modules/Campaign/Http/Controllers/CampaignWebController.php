<?php

namespace App\Modules\Campaign\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Campaign\DTOs\CreateCampaignDTO;
use App\Modules\Campaign\DTOs\UpdateCampaignDTO;
use App\Modules\Campaign\Http\Requests\CreateCampaignRequest;
use App\Modules\Campaign\Http\Requests\UpdateCampaignRequest;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignContact;
use App\Modules\Campaign\Services\CampaignDispatchService;
use App\Modules\Campaign\Services\CampaignService;
use App\Modules\Campaign\Services\CampaignStatisticsService;
use App\Modules\Contacts\Models\BroadcastList;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignWebController extends Controller
{
    public function __construct(
        protected CampaignService $campaignService,
        protected CampaignDispatchService $dispatchService,
        protected CampaignStatisticsService $statisticsService
    ) {}

    public function index(Request $request): View
    {
        $query = Campaign::with('template')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->query('search') . '%');
        }

        $campaigns = $query->paginate(10)->withQueryString();

        $stats = [
            'total'                  => Campaign::count(),
            'running'                => Campaign::where('status', 'running')->count(),
            'completed'              => Campaign::where('status', 'completed')->count(),
            'total_contacts_reached' => Campaign::sum('successful_contacts'),
        ];

        return view('campaigns.index', compact('campaigns', 'stats'));
    }

    /**
     * Show the campaign creation form.
     *
     * Design decision: We intentionally do NOT load all contacts here.
     * Loading 100,000+ contact records into an HTML dropdown is an anti-pattern.
     * The admin selects Broadcast Lists only — audience resolution happens at run-time.
     */
    public function create(): View
    {
        $templates = WhatsAppTemplate::with(['components', 'buttons'])
            ->whereRaw('LOWER(status) = ?', ['approved'])
            ->latest()
            ->get();
        $broadcastLists = BroadcastList::withCount('contacts')->latest()->get();

        return view('campaigns.create', compact('templates', 'broadcastLists'));
    }

    public function store(CreateCampaignRequest $request): RedirectResponse
    {
        $dto = CreateCampaignDTO::fromRequest($request->validated(), $request->user()?->id ?? 1);
        $campaign = $this->campaignService->createCampaign($dto);

        if ($request->boolean('run_immediately')) {
            $this->dispatchService->runCampaign($campaign);
            return redirect()->route('campaigns.show', $campaign->id)
                ->with('success', 'Campaign created and broadcast started successfully!');
        }

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function show(Campaign $campaign, Request $request): View
    {
        $campaign->load(['template', 'broadcastLists', 'logs' => fn($q) => $q->latest()->take(20)]);
        $statistics = $this->statisticsService->getStatistics($campaign);

        $contactsQuery = CampaignContact::with('contact')
            ->where('campaign_id', $campaign->id);

        if ($request->filled('queue_status')) {
            $contactsQuery->where('queue_status', $request->query('queue_status'));
        }

        $campaignContacts = $contactsQuery->paginate(15)->withQueryString();

        return view('campaigns.show', compact('campaign', 'statistics', 'campaignContacts'));
    }

    /**
     * Show the campaign edit form.
     *
     * Passes the IDs of the currently-assigned broadcast lists so the view
     * can pre-select them in the multi-select dropdown.
     */
    public function edit(Campaign $campaign): View
    {
        $templates = WhatsAppTemplate::with(['components', 'buttons'])
            ->whereRaw('LOWER(status) = ?', ['approved'])
            ->latest()
            ->get();
        $broadcastLists = BroadcastList::withCount('contacts')->latest()->get();
        $assignedBroadcastListIds = $campaign->broadcastLists()->pluck('broadcast_lists.id')->toArray();

        return view(
            'campaigns.edit',
            compact('campaign', 'templates', 'broadcastLists', 'assignedBroadcastListIds')
        );
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $dto = UpdateCampaignDTO::fromRequest($request->validated());
        $this->campaignService->updateCampaign($campaign, $dto);

        return redirect()->route('campaigns.show', $campaign->id)
            ->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->campaignService->deleteCampaign($campaign);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    public function duplicate(Campaign $campaign, Request $request): RedirectResponse
    {
        $duplicated = $this->campaignService->duplicateCampaign($campaign, $request->user()?->id ?? 1);

        return redirect()->route('campaigns.edit', $duplicated->id)
            ->with('success', 'Campaign duplicated successfully! Edit the new campaign before running it.');
    }

    public function run(Campaign $campaign): RedirectResponse
    {
        try {
            $this->dispatchService->runCampaign($campaign);
            return redirect()->back()->with('success', 'Campaign broadcast initiated! Audience is being built...');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function pause(Campaign $campaign): RedirectResponse
    {
        try {
            $this->campaignService->pauseCampaign($campaign);
            return redirect()->back()->with('success', 'Campaign execution paused.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function resume(Campaign $campaign): RedirectResponse
    {
        try {
            $resumed = $this->campaignService->resumeCampaign($campaign);
            $this->dispatchService->runCampaign($resumed);
            return redirect()->back()->with('success', 'Campaign execution resumed.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Campaign $campaign): RedirectResponse
    {
        try {
            $this->campaignService->cancelCampaign($campaign);
            return redirect()->back()->with('success', 'Campaign cancelled.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
