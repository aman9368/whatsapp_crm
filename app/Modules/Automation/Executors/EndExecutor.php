<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class EndExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        Log::info("Automation Engine: Reached End Node #{$node->id} for execution #{$execution->id}");

        return NodeExecutionResultDTO::completed([
            'ended_at' => now()->toDateTimeString(),
        ]);
    }
}
