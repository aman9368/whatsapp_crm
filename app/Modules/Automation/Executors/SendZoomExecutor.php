<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class SendZoomExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $meetingId = $node->config['meeting_id'] ?? null;

        if (!$meetingId) {
            return NodeExecutionResultDTO::failed("SendZoomExecutor: Missing required resource binding 'meeting_id' in node #{$node->id}");
        }

        $contact = $execution->contact;

        Log::info("Automation Engine -> Meetings Module: Sending Zoom Meeting Link (Meeting ID {$meetingId}) to Contact +{$contact->phone_number}", [
            'execution_id' => $execution->id,
            'meeting_id'   => $meetingId,
            'contact_id'   => $contact->id,
        ]);

        return NodeExecutionResultDTO::success('always', [
            'sent_meeting_id' => $meetingId,
            'zoom_sent_at' => now()->toDateTimeString(),
        ]);
    }
}
