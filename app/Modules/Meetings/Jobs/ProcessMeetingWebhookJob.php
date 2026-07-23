<?php

namespace App\Modules\Meetings\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Modules\Meetings\Services\WebhookService;

class ProcessMeetingWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $provider,
        public array $payload,
        public ?string $signature = null,
        public ?string $timestamp = null,
        public ?string $rawBody = null
    ) {}

    public function handle(WebhookService $webhookService): void
    {
        $webhookService->process(
            $this->provider,
            $this->payload,
            $this->signature,
            $this->timestamp,
            $this->rawBody
        );
    }
}
