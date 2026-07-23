<?php

namespace App\Modules\Meetings\Services;

use App\Modules\Meetings\Models\MeetingWebhook;
use App\Modules\Meetings\Providers\Zoom\ZoomWebhookHandler;
use Illuminate\Support\Facades\Log;

class WebhookService
{
    public function __construct(
        protected ZoomWebhookHandler $zoomHandler
    ) {}

    public function process(string $provider, array $payload, ?string $signature = null, ?string $timestamp = null, ?string $rawBody = null): MeetingWebhook
    {
        // 1. Replay Attack & Signature Security Verification
        if ($provider === 'zoom' && $signature && $timestamp && $rawBody) {
            if (!$this->zoomHandler->verifySignature($signature, $timestamp, $rawBody)) {
                throw new \InvalidArgumentException("Invalid Zoom Webhook Signature.");
            }
        }

        $eventName = $payload['event'] ?? 'unknown';
        $eventId   = $payload['payload']['object']['id'] ?? $payload['event_id'] ?? null;

        // 2. Persist Webhook Record
        $webhook = MeetingWebhook::create([
            'provider'          => strtolower($provider),
            'event_name'        => $eventName,
            'provider_event_id' => $eventId,
            'payload_json'      => $payload,
        ]);

        // 3. Delegate to Provider Handler
        try {
            if (strtolower($provider) === 'zoom') {
                $this->zoomHandler->handle($payload);
            }

            $webhook->update(['processed_at' => now()]);
        } catch (\Throwable $e) {
            Log::error("Webhook processing error: " . $e->getMessage(), ['webhook_id' => $webhook->id]);
            $webhook->increment('retry_count');
        }

        return $webhook;
    }
}
