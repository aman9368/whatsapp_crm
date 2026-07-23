<?php

namespace App\Modules\Automation\Models;

use App\Modules\Automation\Enums\EdgeType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutomationEdge extends Model
{
    use HasFactory;

    protected $table = 'automation_edges';

    protected $fillable = [
        'workflow_id',
        'source_node_id',
        'target_node_id',
        'condition_type',
        'condition_value',
    ];

    protected $casts = [
        'condition_type' => EdgeType::class,
        'condition_value' => 'array',
    ];

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(AutomationWorkflow::class, 'workflow_id');
    }

    public function sourceNode(): BelongsTo
    {
        return $this->belongsTo(AutomationNode::class, 'source_node_id');
    }

    public function targetNode(): BelongsTo
    {
        return $this->belongsTo(AutomationNode::class, 'target_node_id');
    }
}
