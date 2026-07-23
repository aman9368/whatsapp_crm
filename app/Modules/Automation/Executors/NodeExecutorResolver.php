<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\Enums\NodeType;
use App\Modules\Automation\Exceptions\ExecutorNotFoundException;
use Illuminate\Contracts\Container\Container;

class NodeExecutorResolver
{
    /**
     * Map of NodeType values to Executor Classes
     */
    protected array $executors = [
        NodeType::START->value         => StartExecutor::class,
        NodeType::SEND_TEMPLATE->value => SendTemplateExecutor::class,
        NodeType::SEND_MESSAGE->value  => SendMessageExecutor::class,
        NodeType::WAIT->value          => WaitExecutor::class,
        NodeType::CONDITION->value     => ConditionExecutor::class,
        NodeType::DELAY->value         => DelayExecutor::class,
        NodeType::SEND_ZOOM->value     => SendZoomExecutor::class,
        NodeType::PAYMENT->value       => PaymentExecutor::class,
        NodeType::EMAIL->value         => EmailExecutor::class,
        NodeType::END->value           => EndExecutor::class,
    ];

    public function __construct(protected Container $container) {}

    /**
     * Resolve Executor instance for a given NodeType
     */
    public function resolve(NodeType|string $type): NodeExecutorInterface
    {
        $typeName = $type instanceof NodeType ? $type->value : $type;

        if (!isset($this->executors[$typeName])) {
            throw new ExecutorNotFoundException("No node executor registered for node type: '{$typeName}'");
        }

        return $this->container->make($this->executors[$typeName]);
    }
}
