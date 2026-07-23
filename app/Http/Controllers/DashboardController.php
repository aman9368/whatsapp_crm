<?php

namespace App\Http\Controllers;

use App\Modules\Contacts\Models\Contact;
use App\Modules\Contacts\Models\BroadcastList;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use App\Modules\Campaign\Models\Campaign;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_contacts'     => Contact::count(),
            'active_contacts'    => Contact::where('is_active', true)->count(),
            'opted_out'          => Contact::where('is_opted_out', true)->count(),
            'templates'          => WhatsAppTemplate::count(),
            'approved_templates' => WhatsAppTemplate::whereIn('status', ['APPROVED', 'approved'])->count(),
            'broadcast_lists'    => BroadcastList::count(),
            'total_campaigns'    => Campaign::count(),
            'messages_sent'      => Campaign::sum('successful_contacts'),
        ];

        $recentBroadcastLists = BroadcastList::withCount('contacts')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBroadcastLists'));
    }
}
