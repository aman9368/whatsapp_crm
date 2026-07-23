<?php

namespace App\Modules\Automation\Models;

use App\Modules\Automation\Enums\NodeType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AutomationNode extends Model
{
    use HasFactory;

    protected $table = 'automation_nodes';

    protected $fillable = [
        'workflow_id',
        'type',
        'label',
        'config',
        'pos_x',
        'pos_y',
    ];

    protected $casts = [
        'type' => NodeType::class,
        'config' => 'array',
        'pos_x' => 'integer',
        'pos_y' => 'integer',
    ];

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(AutomationWorkflow::class, 'workflow_id');
    }

    public function outgoingEdges(): HasMany
    {
        return $this->hasMany(AutomationEdge::class, 'source_node_id');
    }

    public function incomingEdges(): HasMany
    {
        return $this->hasMany(AutomationEdge::class, 'target_node_id');
    }

    /**
     * Get outgoing edge matching condition type
     */
    public function getNextEdgeForCondition(string $conditionType): ?AutomationEdge
    {
        $edges = $this->outgoingEdges;

        // First look for explicit condition match (e.g. 'accept', 'payment_success')
        $match = $edges->first(fn (AutomationEdge $edge) => $edge->condition_type->value === $conditionType);

        if ($match) {
            return $match;
        }

        // Fallback to 'always' edge
        return $edges->first(fn (AutomationEdge $edge) => $edge->condition_type->value === 'always');
    }
}
