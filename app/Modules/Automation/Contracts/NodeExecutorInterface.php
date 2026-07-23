<?php

namespace App\Modules\Automation\Contracts;

use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;

interface NodeExecutorInterface
{
    /**
     * Execute the logic for a specific node type.
     *
     * @param AutomationNode $node The node definition containing resource bindings (IDs)
     * @param AutomationExecution $execution The active contact workflow execution context
     * @return NodeExecutionResultDTO Output containing success, status, condition, and context updates
     */
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO;
}
