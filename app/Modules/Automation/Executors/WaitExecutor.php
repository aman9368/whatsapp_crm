<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class WaitExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $eventToWait = $node->config['wait_for_event'] ?? 'user_action';

        Log::info("Automation Engine: Pausing execution #{$execution->id} at Wait Node #{$node->id}", [
            'wait_for_event' => $eventToWait,
        ]);

        return NodeExecutionResultDTO::wait("Waiting for webhook/event: {$eventToWait}", [
            'waiting_since' => now()->toDateTimeString(),
            'expected_event' => $eventToWait,
        ]);
    }
}
