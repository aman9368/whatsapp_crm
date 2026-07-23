<?php

namespace App\Modules\WhatsApp\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use App\Modules\WhatsApp\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stats = [
            'total'    => WhatsAppTemplate::count(),
            'approved' => WhatsAppTemplate::where('status', 'approved')->count(),
            'pending'  => WhatsAppTemplate::where('status', 'pending')->count(),
            'rejected' => WhatsAppTemplate::where('status', 'rejected')->count(),
        ];
        $templates = WhatsAppTemplate::with(['components', 'buttons'])->latest()->get();
        return view('whatsapp.templates.index', compact('templates', 'stats'));
    }

    /**
     * Sync templates from Meta
     */
    public function sync(WhatsAppService $whatsAppService, \App\Modules\WhatsApp\Services\WhatsAppTemplateSyncService $syncService)
    {
        $metaData = $whatsAppService->getTemplates();

        if (!$metaData || !isset($metaData['data'])) {
            return redirect()->route('templates.index')->with('error', 'Failed to fetch templates from Meta. Check WABA ID and Token.');
        }

        $result = $syncService->sync($metaData['data']);

        if ($result['failed'] > 0) {
            return redirect()->route('templates.index')->with('status', "Synced {$result['synced']} templates cleanly. {$result['failed']} templates encountered errors (check logs).");
        }

        return redirect()->route('templates.index')->with('status', "Successfully synced {$result['synced']} templates from Meta.");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('whatsapp.templates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, WhatsAppService $whatsAppService)
    {
        $request->validate([
            'name' => 'required|string|regex:/^[a-z0-9_]+$/|max:512',
            'category' => 'required|string|in:MARKETING,UTILITY,AUTHENTICATION',
            'language' => 'required|string',
            'body_text' => 'required|string|max:1024',
        ]);

        $components = [];

        // 1. Body Component
        $components[] = [
            'type' => 'BODY',
            'text' => $request->body_text
        ];

        // 2. Optional Header (Text only for now)
        if ($request->filled('header_text')) {
            $components[] = [
                'type' => 'HEADER',
                'format' => 'TEXT',
                'text' => $request->header_text
            ];
        }

        // 3. Optional Footer
        if ($request->filled('footer_text')) {
            $components[] = [
                'type' => 'FOOTER',
                'text' => $request->footer_text
            ];
        }

        // 4. Quick Reply Buttons (Accept/Reject specific logic for now)
        if ($request->has('include_buttons')) {
            $components[] = [
                'type' => 'BUTTONS',
                'buttons' => [
                    [
                        'type' => 'QUICK_REPLY',
                        'text' => $request->button_accept_text ?? 'Accept'
                    ],
                    [
                        'type' => 'QUICK_REPLY',
                        'text' => $request->button_reject_text ?? 'Reject'
                    ]
                ]
            ];
        }

        $response = $whatsAppService->createTemplate(
            $request->name,
            $request->language,
            $request->category,
            $components
        );

        if (isset($response['error']) && $response['error'] === true) {
            return back()->withInput()->with('error', 'Meta API Error: ' . $response['message']);
        }

        // Wait a second then sync to pull the newly created template into our DB
        sleep(1);
        app()->call([$this, 'sync'], ['whatsAppService' => $whatsAppService]);

        return redirect()->route('templates.index')->with('status', 'Template successfully created and sent to Meta for approval!');
    }

    /**
     * Display the specified resource.
     */
    public function show(WhatsAppTemplate $template)
    {
        $template->load(['components', 'buttons']);

        // Calculate template usage stats from messages using whatsapp_template_id FK column
        $sentCount = \App\Modules\WhatsApp\Models\Message::where('whatsapp_template_id', $template->id)->count();
        $deliveredCount = \App\Modules\WhatsApp\Models\Message::where('whatsapp_template_id', $template->id)->whereIn('status', ['delivered', 'read'])->count();
        $readCount = \App\Modules\WhatsApp\Models\Message::where('whatsapp_template_id', $template->id)->where('status', 'read')->count();
        $repliesCount = 0; // Default or tracked replies
        $readRate = $sentCount > 0 ? round(($readCount / $sentCount) * 100, 1) . '%' : '0.0%';

        $stats = [
            'sent'      => $sentCount,
            'delivered' => $deliveredCount,
            'read'      => $readCount,
            'replies'   => $repliesCount,
            'read_rate' => $readRate,
        ];

        return view('whatsapp.templates.show', compact('template', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
