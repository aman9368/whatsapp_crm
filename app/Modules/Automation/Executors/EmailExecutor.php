<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class EmailExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $emailTemplateId = $node->config['email_template_id'] ?? null;

        if (!$emailTemplateId) {
            return NodeExecutionResultDTO::failed("EmailExecutor: Missing required resource binding 'email_template_id' in node #{$node->id}");
        }

        $contact = $execution->contact;

        Log::info("Automation Engine -> Email Module: Dispatching Email Template ID {$emailTemplateId} to Contact ID {$contact->id}", [
            'execution_id' => $execution->id,
            'template_id'  => $emailTemplateId,
        ]);

        return NodeExecutionResultDTO::success('always', [
            'email_sent' => true,
            'template_id' => $emailTemplateId,
            'sent_at' => now()->toDateTimeString(),
        ]);
    }
}
