<?php

namespace App\Modules\Automation\DTOs;

use App\Modules\Automation\Enums\ExecutionStatus;

readonly class NodeExecutionResultDTO
{
    public function __construct(
        public bool $success,
        public ExecutionStatus $newStatus,
        public ?string $outputCondition = null,
        public array $updatedContext = [],
        public ?string $errorMessage = null
    ) {}

    public static function success(string $outputCondition = 'always', array $updatedContext = []): self
    {
        return new self(
            success: true,
            newStatus: ExecutionStatus::RUNNING,
            outputCondition: $outputCondition,
            updatedContext: $updatedContext
        );
    }

    public static function wait(string $reason = 'Waiting for event', array $updatedContext = []): self
    {
        return new self(
            success: true,
            newStatus: ExecutionStatus::WAITING,
            outputCondition: null,
            updatedContext: array_merge($updatedContext, ['wait_reason' => $reason])
        );
    }

    public static function completed(array $updatedContext = []): self
    {
        return new self(
            success: true,
            newStatus: ExecutionStatus::COMPLETED,
            outputCondition: null,
            updatedContext: $updatedContext
        );
    }

    public static function failed(string $error): self
    {
        return new self(
            success: false,
            newStatus: ExecutionStatus::FAILED,
            outputCondition: null,
            errorMessage: $error
        );
    }
}
