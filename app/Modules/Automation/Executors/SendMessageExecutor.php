<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class SendMessageExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $messageText = $node->config['message_text'] ?? null;

        if (!$messageText) {
            return NodeExecutionResultDTO::failed("SendMessageExecutor: Missing 'message_text' in node #{$node->id}");
        }

        $contact = $execution->contact;

        Log::info("Automation Engine -> WhatsApp Module: Sending Direct Message to +{$contact->phone_number}", [
            'execution_id' => $execution->id,
            'message' => $messageText,
        ]);

        return NodeExecutionResultDTO::success('always', [
            'last_message_sent' => $messageText,
            'sent_at' => now()->toDateTimeString(),
        ]);
    }
}
