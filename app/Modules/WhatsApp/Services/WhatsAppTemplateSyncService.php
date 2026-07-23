<?php

namespace App\Modules\WhatsApp\Services;

use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use App\Modules\WhatsApp\Models\WhatsAppTemplateButton;
use App\Modules\WhatsApp\Models\WhatsAppTemplateComponent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppTemplateSyncService
{
    /**
     * Synchronize a collection of Meta templates for a specific WABA ID.
     *
     * @param array $templatesData Array of template payloads from Meta API
     * @param string|null $metaBusinessId The WhatsApp Business Account ID (WABA ID)
     * @return array Telemetry and sync summary stats
     */
    public function sync(array $templatesData, ?string $metaBusinessId = null): array
    {
        $syncedCount = 0;
        $failedCount = 0;
        $errors = [];

        $metaBusinessId = $metaBusinessId ?? (string) env('META_WABA_ID', 'default');

        foreach ($templatesData as $templatePayload) {
            try {
                $this->syncTemplate($templatePayload, $metaBusinessId);
                $syncedCount++;
            } catch (Throwable $e) {
                $failedCount++;
                $templateName = $templatePayload['name'] ?? 'Unknown';
                $metaTemplateId = $templatePayload['id'] ?? 'Unknown';

                Log::error("WhatsAppTemplateSyncService: Failed to sync template [{$templateName}] (Meta ID: {$metaTemplateId})", [
                    'meta_template_id' => $metaTemplateId,
                    'template_name'    => $templateName,
                    'error_message'    => $e->getMessage(),
                    'trace'            => $e->getTraceAsString(),
                ]);

                $errors[] = [
                    'meta_template_id' => $metaTemplateId,
                    'name'             => $templateName,
                    'error'            => $e->getMessage(),
                ];
            }
        }

        return [
            'total'  => count($templatesData),
            'synced' => $syncedCount,
            'failed' => $failedCount,
            'errors' => $errors,
        ];
    }

    /**
     * Synchronize a single template within an isolated database transaction.
     *
     * @param array $payload Single template payload from Meta
     * @param string $metaBusinessId
     * @return WhatsAppTemplate
     */
    public function syncTemplate(array $payload, string $metaBusinessId): WhatsAppTemplate
    {
        return DB::transaction(function () use ($payload, $metaBusinessId) {
            // 1. Save or update the parent template metadata
            $template = $this->saveTemplate($payload, $metaBusinessId);

            // 2. Synchronize child components and buttons atomically
            $this->syncComponentsAndButtons($template->id, $payload['components'] ?? []);

            return $template;
        });
    }

    /**
     * Create or update parent WhatsAppTemplate model.
     *
     * @param array $payload
     * @param string $metaBusinessId
     * @return WhatsAppTemplate
     */
    protected function saveTemplate(array $payload, string $metaBusinessId): WhatsAppTemplate
    {
        $metaTemplateId = (string) ($payload['id'] ?? '');

        return WhatsAppTemplate::updateOrCreate(
            ['meta_template_id' => $metaTemplateId],
            [
                'meta_business_id'                => (string) ($payload['meta_business_id'] ?? $metaBusinessId),
                'name'                            => (string) ($payload['name'] ?? ''),
                'language'                        => (string) ($payload['language'] ?? 'en'),
                'category'                        => (string) ($payload['category'] ?? 'UTILITY'),
                'sub_category'                    => isset($payload['sub_category']) ? (string) $payload['sub_category'] : null,
                'parameter_format'                => (string) ($payload['parameter_format'] ?? 'POSITIONAL'),
                'status'                          => strtolower((string) ($payload['status'] ?? 'pending')),
                'disable_ios_autofill'            => (bool) ($payload['disable_ios_autofill'] ?? false),
                'is_primary_device_delivery_only' => (bool) ($payload['is_primary_device_delivery_only'] ?? false),
                'synced_at'                       => now(),
            ]
        );
    }

    /**
     * Atomically replace components and buttons using bulk inserts.
     *
     * @param int $templateId Internal database template ID
     * @param array $components Component payloads from Meta API
     * @return void
     */
    protected function syncComponentsAndButtons(int $templateId, array $components): void
    {
        // Delete all existing components & buttons for this template (Delete-and-Reinsert strategy)
        WhatsAppTemplateComponent::where('template_id', $templateId)->delete();
        WhatsAppTemplateButton::where('template_id', $templateId)->delete();

        if (empty($components)) {
            return;
        }

        $componentsToInsert = [];
        $buttonsToInsert = [];

        foreach ($components as $sortOrder => $component) {
            if (!is_array($component)) {
                continue;
            }

            $type = strtoupper((string) ($component['type'] ?? ''));

            if ($type === 'BUTTONS') {
                $this->prepareButtons($templateId, $component['buttons'] ?? [], $buttonsToInsert);
            } else {
                $this->prepareComponent($templateId, $type, $component, $sortOrder, $componentsToInsert);
            }
        }

        // Perform bulk inserts to minimize database queries & prevent N+1 issues
        if (!empty($componentsToInsert)) {
            WhatsAppTemplateComponent::insert($componentsToInsert);
        }

        if (!empty($buttonsToInsert)) {
            WhatsAppTemplateButton::insert($buttonsToInsert);
        }
    }

    /**
     * Format a single non-button component for bulk insertion.
     */
    protected function prepareComponent(int $templateId, string $type, array $component, int $sortOrder, array &$componentsToInsert): void
    {
        $example = isset($component['example']) ? json_encode($component['example']) : null;

        $componentsToInsert[] = [
            'template_id'  => $templateId,
            'type'         => $type,
            'format'       => isset($component['format']) ? (string) $component['format'] : null,
            'text'         => isset($component['text']) ? (string) $component['text'] : null,
            'example_json' => $example,
            'sort_order'   => $sortOrder,
            'created_at'   => now(),
        ];
    }

    /**
     * Format buttons array for bulk insertion.
     */
    protected function prepareButtons(int $templateId, array $buttons, array &$buttonsToInsert): void
    {
        if (empty($buttons) || !is_array($buttons)) {
            return;
        }

        foreach ($buttons as $buttonOrder => $btn) {
            if (!is_array($btn)) {
                continue;
            }

            $buttonsToInsert[] = [
                'template_id' => $templateId,
                'button_type' => (string) ($btn['type'] ?? 'QUICK_REPLY'),
                'text'        => (string) ($btn['text'] ?? ''),
                'url'         => isset($btn['url']) ? (string) $btn['url'] : null,
                'phone'       => isset($btn['phone_number']) ? (string) $btn['phone_number'] : (isset($btn['phone']) ? (string) $btn['phone'] : null),
                'payload'     => isset($btn['payload']) ? (string) $btn['payload'] : null,
                'sort_order'  => $buttonOrder,
            ];
        }
    }
}
