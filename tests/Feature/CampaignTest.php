<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Contacts\Models\BroadcastList;
use App\Modules\Contacts\Models\Contact;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CampaignTest extends TestCase
{
    use DatabaseTransactions;

    protected function makeApprovedTemplate(): WhatsAppTemplate
    {
        return WhatsAppTemplate::create([
            'name'             => 'hello_world_' . uniqid(),
            'meta_template_id' => 'tpl_' . uniqid(),
            'meta_business_id' => 'biz_' . uniqid(),
            'parameter_format' => 'POSITIONAL',
            'language'         => 'en_US',
            'status'           => 'APPROVED',
            'category'         => 'UTILITY',
        ]);
    }

    /**
     * Campaigns are now created with broadcast_list_ids, not contact_ids.
     * total_contacts = 0 at creation; populated by CampaignAudienceBuilder at run-time.
     * The API response's total_contacts will be 0 — correct by design.
     */
    public function test_campaign_can_be_created_via_api(): void
    {
        $template = $this->makeApprovedTemplate();

        $contact1 = Contact::create(['first_name' => 'John', 'last_name' => 'Doe', 'phone_number' => '123' . rand(100000, 999999), 'is_active' => true]);
        $contact2 = Contact::create(['first_name' => 'Jane', 'last_name' => 'Smith', 'phone_number' => '987' . rand(100000, 999999), 'is_active' => true]);

        // Create a broadcast list and attach the contacts to it
        $list = BroadcastList::create([
            'name'       => 'Summer Promo List',
            'created_by' => 1,
        ]);
        $list->contacts()->sync([$contact1->id, $contact2->id]);

        $response = $this->postJson('/api/campaigns', [
            'name'               => 'Summer Promotion 2026',
            'description'        => 'Test broadcast campaign',
            'template_id'        => $template->id,
            'broadcast_list_ids' => [$list->id],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Summer Promotion 2026')
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.total_contacts', 0); // 0 at creation — built at run-time

        $this->assertDatabaseHas('campaigns', [
            'name'           => 'Summer Promotion 2026',
            'status'         => CampaignStatus::DRAFT->value,
            'total_contacts' => 0,
        ]);

        // Verify the broadcast list pivot row was created
        $campaign = Campaign::where('name', 'Summer Promotion 2026')->first();
        $this->assertNotNull($campaign);
        $this->assertDatabaseHas('campaign_broadcast_lists', [
            'campaign_id'       => $campaign->id,
            'broadcast_list_id' => $list->id,
        ]);
    }

    public function test_campaign_can_be_duplicated(): void
    {
        $template = $this->makeApprovedTemplate();

        $list = BroadcastList::create([
            'name'       => 'Dupe Test List',
            'created_by' => 1,
        ]);

        $campaign = Campaign::create([
            'business_id'    => 1,
            'name'           => 'Original Campaign',
            'template_id'    => $template->id,
            'status'         => CampaignStatus::DRAFT,
            'total_contacts' => 0,
            'created_by'     => 1,
        ]);
        $campaign->broadcastLists()->sync([$list->id]);

        $response = $this->postJson("/api/campaigns/{$campaign->id}/duplicate");

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Copy of Original Campaign');

        $this->assertDatabaseHas('campaigns', [
            'name'   => 'Copy of Original Campaign',
            'status' => CampaignStatus::DRAFT->value,
        ]);

        // Verify broadcast lists were copied to the duplicated campaign
        $duplicated = Campaign::where('name', 'Copy of Original Campaign')->first();
        $this->assertNotNull($duplicated);
        $this->assertDatabaseHas('campaign_broadcast_lists', [
            'campaign_id'       => $duplicated->id,
            'broadcast_list_id' => $list->id,
        ]);
    }
}
