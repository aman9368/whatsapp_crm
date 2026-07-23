<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class SendTemplateExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $templateId = $node->config['template_id'] ?? null;

        if (!$templateId) {
            return NodeExecutionResultDTO::failed("SendTemplateExecutor: Missing required resource binding 'template_id' in node #{$node->id}");
        }

        // Contact phone number & details loaded cleanly
        $contact = $execution->contact;
        if (!$contact) {
            return NodeExecutionResultDTO::failed("SendTemplateExecutor: Contact record missing for execution #{$execution->id}");
        }

        Log::info("Automation Engine -> WhatsApp Module: Sending WhatsApp Template ID {$templateId} to Contact +{$contact->phone_number}", [
            'execution_id' => $execution->id,
            'template_id'  => $templateId,
            'phone'        => $contact->phone_number,
        ]);

        // Record template dispatch in execution context for webhooks / downstream conditions
        return NodeExecutionResultDTO::success('always', [
            'last_template_sent_id' => $templateId,
            'sent_at' => now()->toDateTimeString(),
        ]);
    }
}
