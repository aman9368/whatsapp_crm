<?php

namespace App\Modules\WhatsApp\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\WhatsApp\Models\Broadcast;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use App\Modules\Contacts\Models\Contact;
use App\Modules\WhatsApp\Jobs\DispatchBroadcastJob;
use Illuminate\Http\Request;

class BroadcastController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $broadcasts = Broadcast::with('template')->latest()->paginate(15);
        return view('whatsapp.broadcasts.index', compact('broadcasts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $templates = WhatsAppTemplate::whereIn('status', ['APPROVED', 'approved'])->get();
        $contactCount = Contact::where('is_active', true)->where('is_opted_out', false)->count();

        return view('whatsapp.broadcasts.create', compact('templates', 'contactCount'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message_template_id' => 'required|exists:whatsapp_templates,id',
            'scheduled_at' => 'nullable|date|after_or_equal:now',
        ]);

        $contactCount = Contact::where('is_active', true)->where('is_opted_out', false)->count();
        if ($contactCount === 0) {
            return back()->with('error', 'You have no active contacts to send a broadcast to.');
        }

        $broadcast = Broadcast::create([
            'name' => $validated['name'],
            'message_template_id' => $validated['message_template_id'],
            'status' => 'pending',
            'total_messages' => $contactCount,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
        ]);

        // Dispatch the job to chunk contacts and queue messages
        if (!empty($validated['scheduled_at'])) {
            DispatchBroadcastJob::dispatch($broadcast)->delay(\Carbon\Carbon::parse($validated['scheduled_at']));
            $msg = 'Broadcast scheduled successfully! It will begin sending at ' . \Carbon\Carbon::parse($validated['scheduled_at'])->format('M d, Y H:i');
        } else {
            DispatchBroadcastJob::dispatch($broadcast);
            $msg = 'Broadcast scheduled successfully! It will begin sending shortly.';
        }

        return redirect()->route('broadcasts.index')->with('status', $msg);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $broadcast = Broadcast::with('template')->findOrFail($id);

        $stats = [
            'total' => $broadcast->total_messages,
            'sent' => $broadcast->successfully_sent,
            'failed' => $broadcast->failed_messages,
        ];

        return view('whatsapp.broadcasts.show', compact('broadcast', 'stats'));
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
        $broadcast = Broadcast::findOrFail($id);
        $broadcast->delete();
        return redirect()->route('broadcasts.index')->with('status', 'Broadcast deleted successfully.');
    }

    /**
     * Trigger the queue worker manually to process pending messages.
     */
    public function processQueue()
    {
        \Illuminate\Support\Facades\Artisan::call('queue:work', ['--stop-when-empty' => true]);
        return back()->with('status', 'Background process triggered! Any scheduled messages that are due have been sent.');
    }
}
