<?php

namespace App\Modules\WhatsApp\Jobs;

use App\Modules\WhatsApp\Models\Broadcast;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class DispatchBroadcastJob implements ShouldQueue
{
    use Queueable;

    public $broadcast;

    /**
     * Create a new job instance.
     */
    public function __construct(Broadcast $broadcast)
    {
        $this->broadcast = $broadcast;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->broadcast->update(['status' => 'processing']);

        Contact::where('is_active', true)->where('is_opted_out', false)->chunk(500, function ($contacts) {
            foreach ($contacts as $contact) {
                // Dispatch individual message job
                // We use delay/rate limiting in the SendMessageJob itself or Queue worker
                \App\Jobs\SendMessageJob::dispatch($contact, $this->broadcast);
            }
        });
    }
}
