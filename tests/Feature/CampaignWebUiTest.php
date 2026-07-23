<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CampaignWebUiTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
    }

    public function test_campaign_index_page_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get('/campaigns');
        $response->assertStatus(200);
        $response->assertSee('All Campaigns', false);
    }

    public function test_campaign_create_page_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get('/campaigns/create');
        $response->assertStatus(200);
        $response->assertSee('Create New WhatsApp Campaign', false);
    }

    public function test_campaign_show_page_can_be_rendered(): void
    {
        $template = WhatsAppTemplate::create([
            'name' => 'tpl_view_' . uniqid(),
            'meta_template_id' => 'tpl_' . uniqid(),
            'meta_business_id' => 'biz_' . uniqid(),
            'parameter_format' => 'POSITIONAL',
            'language' => 'en_US',
            'status' => 'APPROVED',
            'category' => 'UTILITY',
        ]);

        $campaign = Campaign::create([
            'business_id' => 1,
            'name' => 'View Test Campaign',
            'template_id' => $template->id,
            'status' => CampaignStatus::DRAFT,
            'total_contacts' => 0,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/campaigns/{$campaign->id}");
        $response->assertStatus(200);
        $response->assertSee('View Test Campaign', false);
    }
}
