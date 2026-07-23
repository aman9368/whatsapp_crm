<?php

namespace Tests\Feature\Automation;

use App\Modules\Automation\Models\AutomationWorkflow;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_workflow(): void
    {
        $workflow = AutomationWorkflow::create([
            'name' => 'Sample WhatsApp Campaign Workflow',
            'description' => 'Sends WhatsApp template and Zoom meeting link',
            'status' => 'draft',
        ]);

        $this->assertDatabaseHas('automation_workflows', [
            'id' => $workflow->id,
            'name' => 'Sample WhatsApp Campaign Workflow',
            'status' => 'draft',
        ]);
    }

    public function test_can_add_nodes_and_edges_to_workflow(): void
    {
        $workflow = AutomationWorkflow::create([
            'name' => 'Test Workflow',
            'status' => 'draft',
        ]);

        $startNode = $workflow->nodes()->create([
            'type' => 'start',
            'label' => 'Start',
        ]);

        $templateNode = $workflow->nodes()->create([
            'type' => 'send_template',
            'label' => 'Send WhatsApp Template',
            'config' => ['template_id' => 15],
        ]);

        $edge = $workflow->edges()->create([
            'source_node_id' => $startNode->id,
            'target_node_id' => $templateNode->id,
            'condition_type' => 'always',
        ]);

        $this->assertDatabaseHas('automation_nodes', ['id' => $startNode->id]);
        $this->assertDatabaseHas('automation_nodes', ['id' => $templateNode->id]);
        $this->assertDatabaseHas('automation_edges', ['id' => $edge->id]);
    }
}
