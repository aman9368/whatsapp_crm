<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class StartExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        Log::info("Automation Engine: Workflow started for execution ID #{$execution->id}", [
            'contact_id' => $execution->contact_id,
            'workflow_id' => $execution->workflow_id,
        ]);

        return NodeExecutionResultDTO::success('always', [
            'started_at' => now()->toDateTimeString(),
        ]);
    }
}
