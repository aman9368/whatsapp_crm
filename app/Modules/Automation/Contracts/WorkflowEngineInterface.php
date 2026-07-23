<?php

namespace App\Modules\Automation\Contracts;

use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationWorkflow;

interface WorkflowEngineInterface
{
    public function startWorkflow(AutomationWorkflow $workflow, int $contactId, array $initialContext = []): AutomationExecution;

    public function executeCurrentNode(AutomationExecution $execution): void;

    public function advanceToNextNode(AutomationExecution $execution, string $triggerCondition = 'always', array $eventPayload = []): void;

    public function handleWebhookTrigger(string $triggerType, string|int $identifier, array $payload = []): int;

    public function completeExecution(AutomationExecution $execution): void;

    public function failExecution(AutomationExecution $execution, \Throwable $exception): void;
}
