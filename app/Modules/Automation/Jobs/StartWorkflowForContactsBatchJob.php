<?php

namespace App\Modules\Automation\Jobs;

use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use App\Modules\Automation\Models\AutomationWorkflow;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class StartWorkflowForContactsBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 600;

    /**
     * @param int $workflowId
     * @param array $contactIds List of contact IDs (or empty array to target all active contacts)
     * @param array $initialContext
     */
    public function __construct(
        public int $workflowId,
        public array $contactIds = [],
        public array $initialContext = []
    ) {
        $this->onQueue(config('automation.queue', 'automations'));
    }

    public function handle(WorkflowEngineInterface $engine): void
    {
        $workflow = AutomationWorkflow::find($this->workflowId);

        if (!$workflow || $workflow->status->value !== 'published') {
            Log::error("StartWorkflowForContactsBatchJob: Workflow #{$this->workflowId} not found or not published.");
            return;
        }

        $query = Contact::query()->where('is_active', true);

        if (!empty($this->contactIds)) {
            $query->whereIn('id', $this->contactIds);
        }

        $totalEnqueued = 0;

        // Chunk by 500 records to prevent memory overflow when processing 50,000+ contacts
        $query->chunkById(500, function ($contacts) use ($workflow, $engine, &$totalEnqueued) {
            foreach ($contacts as $contact) {
                try {
                    $engine->startWorkflow($workflow, $contact->id, $this->initialContext);
                    $totalEnqueued++;
                } catch (\Throwable $e) {
                    Log::error("Failed starting workflow #{$workflow->id} for contact #{$contact->id}: " . $e->getMessage());
                }
            }
        });

        Log::info("StartWorkflowForContactsBatchJob: Enqueued {$totalEnqueued} contact workflow executions for Workflow #{$workflow->id}");
    }
}
