<?php

namespace App\Modules\Automation\Jobs;

use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use App\Modules\Automation\Enums\ExecutionStatus;
use App\Modules\Automation\Models\AutomationExecution;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ResumeWaitingWorkflowJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $executionId,
        public string $triggerCondition = 'always',
        public array $eventPayload = []
    ) {
        $this->onQueue(config('automation.queue', 'automations'));
    }

    public function handle(WorkflowEngineInterface $engine): void
    {
        $execution = AutomationExecution::find($this->executionId);

        if (!$execution || $execution->status->value !== ExecutionStatus::WAITING->value) {
            Log::info("ResumeWaitingWorkflowJob: Execution #{$this->executionId} is not in WAITING state.");
            return;
        }

        $execution->update(['status' => ExecutionStatus::RUNNING->value]);
        $engine->advanceToNextNode($execution, $this->triggerCondition, $this->eventPayload);
    }
}
