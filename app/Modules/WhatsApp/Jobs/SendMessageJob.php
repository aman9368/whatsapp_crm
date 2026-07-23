<?php

namespace App\Modules\WhatsApp\Jobs;

use App\Modules\WhatsApp\Models\Broadcast;
use App\Modules\Contacts\Models\Contact;
use App\Modules\WhatsApp\Models\Message;
use App\Modules\WhatsApp\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Support\Facades\Log;

class SendMessageJob implements ShouldQueue
{
    use Queueable;

    public $contact;
    public $broadcast;

    /**
     * Create a new job instance.
     */
    public function __construct(Contact $contact, Broadcast $broadcast)
    {
        $this->contact = $contact;
        $this->broadcast = $broadcast;
    }

    /**
     * Get the middleware the job should pass through.
     */
    public function middleware(): array
    {
        return [new RateLimited('whatsapp_api')];
    }

    /**
     * Execute the job.
     */
    public function handle(WhatsAppService $whatsAppService): void
    {
        // Check if opted out in the meantime
        if ($this->contact->status === 'opted_out') {
            return;
        }

        $template = $this->broadcast->template;

        // Send the message
        $response = $whatsAppService->sendTemplateMessage(
            $this->contact->phone_number,
            $template->name,
            $template->language
        );

        // Record the message in the database
        $messageStatus = 'failed';
        $wamid = null;
        $errorReason = null;

        if (isset($response['messages'][0]['id'])) {
            $messageStatus = 'sent';
            $wamid = $response['messages'][0]['id'];
            
            // Increment success count
            $this->broadcast->increment('successfully_sent');
        } else {
            $errorReason = json_encode($response);
            $this->broadcast->increment('failed_messages');
            Log::error('WhatsApp API sending failed: ', $response);
        }

        Message::create([
            'contact_id' => $this->contact->id,
            'broadcast_id' => $this->broadcast->id,
            'message_template_id' => $template->id,
            'wamid' => $wamid,
            'status' => $messageStatus,
            'error_reason' => $errorReason,
        ]);
        
        // If all messages sent, update broadcast status
        if ($this->broadcast->successfully_sent + $this->broadcast->failed_messages >= $this->broadcast->total_messages) {
            $this->broadcast->update(['status' => 'completed']);
        }
    }
}
