<?php

namespace App\Modules\Campaign\Jobs;

use App\Modules\Campaign\Enums\CampaignContactStatus;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Campaign\Models\CampaignContact;
use App\Modules\WhatsApp\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendCampaignBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 5;

    public function __construct(
        public int $campaignId,
        public array $campaignContactIds
    ) {}

    public function handle(WhatsAppService $whatsAppService): void
    {
        /** @var Campaign|null $campaign */
        $campaign = Campaign::with('template')->find($this->campaignId);

        if (!$campaign || $campaign->status !== CampaignStatus::RUNNING) {
            return;
        }

        $template = $campaign->template;
        if (!$template) {
            return;
        }

        $campaignContacts = CampaignContact::with('contact')
            ->whereIn('id', $this->campaignContactIds)
            ->get();

        $successCount = 0;
        $failCount = 0;

        foreach ($campaignContacts as $cc) {
            // Re-check campaign cancellation or pause
            if (in_array($campaign->fresh()->status, [CampaignStatus::PAUSED, CampaignStatus::CANCELLED], true)) {
                break;
            }

            $contact = $cc->contact;
            $phone = $contact?->phone_number ?? $contact?->phone;
            if (!$contact || empty($phone)) {
                $cc->update([
                    'queue_status' => CampaignContactStatus::FAILED->value,
                    'error_message' => 'Contact missing phone number.',
                    'failed_at' => now(),
                ]);
                $failCount++;
                continue;
            }

            try {
                $cc->update(['queue_status' => CampaignContactStatus::PROCESSING->value]);

                $response = $whatsAppService->sendTemplateMessage(
                    $phone,
                    $template->name,
                    $template->language ?? 'en_US'
                );

                if (isset($response['messages'][0]['id'])) {
                    $providerMsgId = $response['messages'][0]['id'];

                    $cc->update([
                        'queue_status' => CampaignContactStatus::SENT->value,
                        'provider_message_id' => $providerMsgId,
                        'sent_at' => now(),
                    ]);
                    $successCount++;
                } else {
                    $errorMsg = $response['error']['message'] ?? 'Unknown Meta API error.';
                    $cc->update([
                        'queue_status' => CampaignContactStatus::FAILED->value,
                        'error_message' => $errorMsg,
                        'failed_at' => now(),
                    ]);
                    $failCount++;
                }
            } catch (Throwable $e) {
                $cc->update([
                    'queue_status' => CampaignContactStatus::FAILED->value,
                    'error_message' => $e->getMessage(),
                    'failed_at' => now(),
                ]);
                $failCount++;
            }
        }

        // Trigger asynchronous progress update
        if ($successCount > 0 || $failCount > 0) {
            UpdateCampaignProgressJob::dispatch(
                $this->campaignId,
                $successCount,
                $failCount
            );
        }
    }
}
