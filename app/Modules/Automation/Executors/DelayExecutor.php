<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Jobs\ResumeWaitingWorkflowJob;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class DelayExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $delaySeconds = (int) ($node->config['delay_seconds'] ?? 60);

        Log::info("Automation Engine: Scheduling Delay of {$delaySeconds}s for execution #{$execution->id}");

        // Dispatch delayed queue job to resume execution after specified delay
        ResumeWaitingWorkflowJob::dispatch($execution->id, 'always')
            ->delay(now()->addSeconds($delaySeconds));

        return NodeExecutionResultDTO::wait("Delayed for {$delaySeconds} seconds", [
            'delay_seconds' => $delaySeconds,
            'resume_at' => now()->addSeconds($delaySeconds)->toDateTimeString(),
        ]);
    }
}
