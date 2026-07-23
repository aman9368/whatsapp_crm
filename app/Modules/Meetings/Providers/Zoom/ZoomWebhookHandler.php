<?php

namespace App\Modules\Meetings\Providers\Zoom;

use App\Modules\Meetings\Models\Meeting;
use Illuminate\Support\Facades\Log;

class ZoomWebhookHandler
{
    /**
     * Verify Zoom Webhook Signature (Security).
     */
    public function verifySignature(string $signature, string $timestamp, string $body): bool
    {
        $secretToken = config('meetings.providers.zoom.webhook_secret');
        if (empty($secretToken)) {
            return true; // Bypass in dev if secret not configured
        }

        $message = "v0:{$timestamp}:{$body}";
        $hash = hash_hmac('sha256', $message, $secretToken);
        $expectedSignature = "v0={$hash}";

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Process Zoom Webhook Payload.
     */
    public function handle(array $payload): void
    {
        $event = $payload['event'] ?? null;
        $object = $payload['payload']['object'] ?? [];

        Log::info("Processing Zoom Webhook Event [{$event}]", ['meeting_id' => $object['id'] ?? null]);

        switch ($event) {
            case 'endpoint.url_validation':
                // Handle Zoom Webhook URL Validation challenge
                break;

            case 'meeting.started':
                if (isset($object['id'])) {
                    Meeting::where('provider_meeting_id', (string) $object['id'])
                        ->update(['status' => 'started', 'last_synced_at' => now()]);
                }
                break;

            case 'meeting.ended':
                if (isset($object['id'])) {
                    Meeting::where('provider_meeting_id', (string) $object['id'])
                        ->update(['status' => 'ended', 'last_synced_at' => now()]);
                }
                break;

            case 'meeting.deleted':
                if (isset($object['id'])) {
                    Meeting::where('provider_meeting_id', (string) $object['id'])->delete();
                }
                break;
        }
    }
}
