<?php

namespace App\Modules\Automation\DTOs;

use App\Modules\Automation\Enums\ExecutionStatus;

readonly class ExecutionContextDTO
{
    public function __construct(
        public int $executionId,
        public int $workflowId,
        public int $contactId,
        public ?int $currentNodeId,
        public ExecutionStatus $status,
        public array $contextData = [],
        public ?string $lastEvent = null
    ) {}
}
