<?php

namespace App\Modules\Automation\Jobs;

use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use App\Modules\Automation\Models\AutomationExecution;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExecuteWorkflowStepJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(public int $executionId)
    {
        $this->onQueue(config('automation.queue', 'automations'));
    }

    public function handle(WorkflowEngineInterface $engine): void
    {
        $execution = AutomationExecution::with(['workflow', 'contact', 'currentNode'])->find($this->executionId);

        if (!$execution) {
            Log::warning("ExecuteWorkflowStepJob: Execution #{$this->executionId} not found.");
            return;
        }

        $engine->executeCurrentNode($execution);
    }
}
