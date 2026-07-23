<?php

namespace App\Modules\Automation\DTOs;

use App\Modules\Automation\Enums\NodeType;

readonly class WorkflowNodeDTO
{
    public function __construct(
        public int $id,
        public int $workflowId,
        public NodeType $type,
        public ?string $label,
        public array $config,
        public int $posX = 0,
        public int $posY = 0
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            workflowId: (int) $data['workflow_id'],
            type: is_string($data['type']) ? NodeType::from($data['type']) : $data['type'],
            label: $data['label'] ?? null,
            config: $data['config'] ?? [],
            posX: (int) ($data['pos_x'] ?? 0),
            posY: (int) ($data['pos_y'] ?? 0)
        );
    }
}
