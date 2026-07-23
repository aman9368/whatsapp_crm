<?php

namespace App\Modules\Automation\Models;

use App\Modules\Contacts\Models\Contact;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutomationLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'automation_logs';

    protected $fillable = [
        'execution_id',
        'workflow_id',
        'contact_id',
        'node_id',
        'previous_node_id',
        'event',
        'status',
        'payload',
        'error_message',
        'execution_time_ms',
        'created_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'execution_time_ms' => 'integer',
        'created_at' => 'datetime',
    ];

    public function execution(): BelongsTo
    {
        return $this->belongsTo(AutomationExecution::class, 'execution_id');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(AutomationWorkflow::class, 'workflow_id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(AutomationNode::class, 'node_id');
    }
}
