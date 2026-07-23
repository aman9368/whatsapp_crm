<?php

namespace App\Modules\Automation\Services;

use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use App\Modules\Automation\Enums\ExecutionStatus;
use App\Modules\Automation\Executors\NodeExecutorResolver;
use App\Modules\Automation\Jobs\ExecuteWorkflowStepJob;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationLog;
use App\Modules\Automation\Models\AutomationNode;
use App\Modules\Automation\Models\AutomationWorkflow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorkflowEngineService implements WorkflowEngineInterface
{
    public function __construct(
        protected NodeExecutorResolver $resolver,
        protected WorkflowValidationService $validator
    ) {}

    /**
     * Start a new workflow execution for a contact
     */
    public function startWorkflow(AutomationWorkflow $workflow, int $contactId, array $initialContext = []): AutomationExecution
    {
        $startNode = $workflow->getStartNode();

        if (!$startNode) {
            throw new \RuntimeException("Cannot start workflow #{$workflow->id}: Start node missing.");
        }

        return DB::transaction(function () use ($workflow, $contactId, $startNode, $initialContext) {
            $execution = AutomationExecution::create([
                'workflow_id'     => $workflow->id,
                'contact_id'      => $contactId,
                'current_node_id' => $startNode->id,
                'status'          => ExecutionStatus::RUNNING->value,
                'context_data'    => $initialContext,
                'started_at'      => now(),
            ]);

            $this->logEvent($execution, $startNode->id, null, 'workflow_started', 'success', $initialContext);

            // Queue the execution step asynchronously
            ExecuteWorkflowStepJob::dispatch($execution->id);

            return $execution;
        });
    }

    /**
     * Execute the current node for an execution instance
     */
    public function executeCurrentNode(AutomationExecution $execution): void
    {
        if ($execution->status->value !== ExecutionStatus::RUNNING->value) {
            Log::warning("WorkflowEngine: Skipping execution #{$execution->id} - status is '{$execution->status->value}'");
            return;
        }

        $currentNode = $execution->currentNode;

        if (!$currentNode) {
            $this->completeExecution($execution);
            return;
        }

        $startTime = microtime(true);

        try {
            // Resolve executor via Strategy Pattern
            $executor = $this->resolver->resolve($currentNode->type);

            // Execute node logic
            $result = $executor->execute($currentNode, $execution);
            $executionTimeMs = (int) round((microtime(true) - $startTime) * 1000);

            // Merge updated context
            $updatedContext = array_merge($execution->context_data ?? [], $result->updatedContext);

            if (!$result->success) {
                $this->failExecution($execution, new \RuntimeException($result->errorMessage ?? 'Node execution failed'));
                return;
            }

            // Update execution state
            $execution->update([
                'status' => $result->newStatus->value,
                'context_data' => $updatedContext,
            ]);

            $this->logEvent($execution, $currentNode->id, null, 'node_executed', 'success', $result->updatedContext, null, $executionTimeMs);

            // If node halted execution to wait for webhook or delay, stop traversing
            if ($result->newStatus === ExecutionStatus::WAITING) {
                return;
            }

            // If node signals completion (End Node)
            if ($result->newStatus === ExecutionStatus::COMPLETED) {
                $this->completeExecution($execution);
                return;
            }

            // Move to next node in the graph
            $this->advanceToNextNode($execution, $result->outputCondition ?? 'always');

        } catch (\Throwable $e) {
            $this->failExecution($execution, $e);
        }
    }

    /**
     * Traverse the graph from the current node to the next connected node
     */
    public function advanceToNextNode(AutomationExecution $execution, string $triggerCondition = 'always', array $eventPayload = []): void
    {
        $currentNode = $execution->currentNode;
        if (!$currentNode) {
            $this->completeExecution($execution);
            return;
        }

        $nextEdge = $currentNode->getNextEdgeForCondition($triggerCondition);

        if (!$nextEdge || !$nextEdge->target_node_id) {
            Log::info("WorkflowEngine: End of path reached for execution #{$execution->id}");
            $this->completeExecution($execution);
            return;
        }

        $targetNode = AutomationNode::find($nextEdge->target_node_id);

        if (!$targetNode) {
            $this->completeExecution($execution);
            return;
        }

        // Advance current node
        $execution->update([
            'current_node_id' => $targetNode->id,
            'status'          => ExecutionStatus::RUNNING->value,
            'context_data'    => array_merge($execution->context_data ?? [], $eventPayload),
        ]);

        $this->logEvent($execution, $targetNode->id, $currentNode->id, 'advanced_to_next_node', 'success', [
            'trigger_condition' => $triggerCondition,
            'edge_id' => $nextEdge->id,
        ]);

        // Dispatch next step job
        ExecuteWorkflowStepJob::dispatch($execution->id);
    }

    /**
     * Handle incoming webhooks (Meta WhatsApp, Payments, Zoom events)
     */
    public function handleWebhookTrigger(string $triggerType, string|int $identifier, array $payload = []): int
    {
        // Find executions waiting for this webhook event
        $executions = AutomationExecution::where('status', ExecutionStatus::WAITING->value)
            ->whereHas('contact', function ($q) use ($identifier) {
                $q->where('id', $identifier)
                  ->orWhere('phone_number', $identifier);
            })
            ->get();

        $processedCount = 0;

        foreach ($executions as $execution) {
            Log::info("WorkflowEngine: Processing Webhook trigger '{$triggerType}' for Execution #{$execution->id}");

            $this->logEvent($execution, $execution->current_node_id, null, 'webhook_received', 'success', [
                'trigger_type' => $triggerType,
                'payload' => $payload,
            ]);

            // Transition status back to RUNNING and advance
            $execution->update(['status' => ExecutionStatus::RUNNING->value]);
            $this->advanceToNextNode($execution, $triggerType, $payload);
            $processedCount++;
        }

        return $processedCount;
    }

    public function completeExecution(AutomationExecution $execution): void
    {
        $execution->update([
            'status'       => ExecutionStatus::COMPLETED->value,
            'completed_at' => now(),
        ]);

        $this->logEvent($execution, $execution->current_node_id, null, 'workflow_completed', 'success');
        Log::info("WorkflowEngine: Execution #{$execution->id} completed successfully.");
    }

    public function failExecution(AutomationExecution $execution, \Throwable $exception): void
    {
        $execution->update([
            'status'    => ExecutionStatus::FAILED->value,
            'failed_at' => now(),
        ]);

        $this->logEvent($execution, $execution->current_node_id, null, 'workflow_failed', 'failed', [], $exception->getMessage());
        Log::error("WorkflowEngine: Execution #{$execution->id} failed: " . $exception->getMessage());
    }

    protected function logEvent(
        AutomationExecution $execution,
        ?int $nodeId,
        ?int $previousNodeId,
        string $event,
        string $status,
        array $payload = [],
        ?string $errorMessage = null,
        ?int $executionTimeMs = null
    ): void {
        AutomationLog::create([
            'execution_id'      => $execution->id,
            'workflow_id'       => $execution->workflow_id,
            'contact_id'        => $execution->contact_id,
            'node_id'           => $nodeId,
            'previous_node_id'  => $previousNodeId,
            'event'             => $event,
            'status'            => $status,
            'payload'           => $payload,
            'error_message'     => $errorMessage,
            'execution_time_ms' => $executionTimeMs,
            'created_at'        => now(),
        ]);
    }
}
