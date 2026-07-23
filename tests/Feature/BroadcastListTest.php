<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Contacts\Models\BroadcastList;
use App\Modules\Contacts\Models\Contact;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BroadcastListTest extends TestCase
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

    public function test_broadcast_list_index_page_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get('/broadcast-lists');
        $response->assertStatus(200);
        $response->assertSee('All Broadcast Lists', false);
    }

    public function test_broadcast_list_can_be_created_and_contacts_assigned(): void
    {
        $contact1 = Contact::create(['first_name' => 'John', 'last_name' => 'Doe', 'phone_number' => '123' . rand(100000, 999999), 'is_active' => true]);
        $contact2 = Contact::create(['first_name' => 'Jane', 'last_name' => 'Smith', 'phone_number' => '987' . rand(100000, 999999), 'is_active' => true]);

        $response = $this->actingAs($this->user)->post('/broadcast-lists', [
            'name'        => 'VIP Customers List',
            'description' => 'High value leads and buyers',
            'contact_ids' => [$contact1->id, $contact2->id],
        ]);

        $response->assertRedirect('/broadcast-lists');

        $this->assertDatabaseHas('broadcast_lists', [
            'name' => 'VIP Customers List',
        ]);

        $list = BroadcastList::where('name', 'VIP Customers List')->first();
        $this->assertNotNull($list);
        $this->assertEquals(2, $list->contacts()->count());
    }

    /**
     * Campaigns now only accept broadcast_list_ids.
     * total_contacts is 0 at creation — it is populated by CampaignAudienceBuilder
     * at run-time when the admin clicks "Run Campaign".
     * We assert: the pivot rows exist in campaign_broadcast_lists.
     */
    public function test_campaign_can_be_created_targeting_broadcast_list(): void
    {
        $template = WhatsAppTemplate::create([
            'name'             => 'bcast_tpl_' . uniqid(),
            'meta_template_id' => 'tpl_' . uniqid(),
            'meta_business_id' => 'biz_' . uniqid(),
            'parameter_format' => 'POSITIONAL',
            'language'         => 'en_US',
            'status'           => 'APPROVED',
            'category'         => 'UTILITY',
        ]);

        $contact1 = Contact::create(['first_name' => 'Alice', 'last_name' => 'Wonder', 'phone_number' => '111' . rand(100000, 999999), 'is_active' => true]);
        $contact2 = Contact::create(['first_name' => 'Bob', 'last_name' => 'Builder', 'phone_number' => '222' . rand(100000, 999999), 'is_active' => true]);

        $list = BroadcastList::create([
            'name'        => 'Promo Audience',
            'description' => 'Target list',
            'created_by'  => $this->user->id,
        ]);
        $list->contacts()->sync([$contact1->id, $contact2->id]);

        $response = $this->actingAs($this->user)->post('/campaigns', [
            'name'               => 'Promo Broadcast Campaign',
            'description'        => 'Sending to broadcast list',
            'template_id'        => $template->id,
            'broadcast_list_ids' => [$list->id],
        ]);

        $response->assertRedirect('/campaigns');

        // Campaign is created with total_contacts = 0 at creation time.
        // The audience snapshot is built asynchronously at run-time.
        $this->assertDatabaseHas('campaigns', [
            'name'           => 'Promo Broadcast Campaign',
            'total_contacts' => 0,
        ]);

        // Verify the broadcast list was linked in the pivot table
        $campaign = Campaign::where('name', 'Promo Broadcast Campaign')->first();
        $this->assertNotNull($campaign);
        $this->assertDatabaseHas('campaign_broadcast_lists', [
            'campaign_id'      => $campaign->id,
            'broadcast_list_id' => $list->id,
        ]);
        $this->assertEquals(1, $campaign->broadcastLists()->count());
    }

    /**
     * Single contact targeting is no longer supported directly.
     * The correct approach is: create a broadcast list with one contact,
     * then target that list. This test verifies that workflow.
     */
    public function test_campaign_can_be_created_targeting_single_contact_via_broadcast_list(): void
    {
        $template = WhatsAppTemplate::create([
            'name'             => 'single_tpl_' . uniqid(),
            'meta_template_id' => 'tpl_' . uniqid(),
            'meta_business_id' => 'biz_' . uniqid(),
            'parameter_format' => 'POSITIONAL',
            'language'         => 'en_US',
            'status'           => 'APPROVED',
            'category'         => 'UTILITY',
        ]);

        $contact = Contact::create(['first_name' => 'Charlie', 'last_name' => 'Brown', 'phone_number' => '333' . rand(100000, 999999), 'is_active' => true]);

        // Create a single-contact broadcast list
        $list = BroadcastList::create([
            'name'       => 'Charlie Only',
            'created_by' => $this->user->id,
        ]);
        $list->contacts()->sync([$contact->id]);

        $response = $this->actingAs($this->user)->post('/campaigns', [
            'name'               => 'Single Contact Campaign',
            'template_id'        => $template->id,
            'broadcast_list_ids' => [$list->id],
        ]);

        $response->assertRedirect('/campaigns');

        $this->assertDatabaseHas('campaigns', [
            'name'           => 'Single Contact Campaign',
            'total_contacts' => 0, // Populated at run-time by CampaignAudienceBuilder
        ]);

        $campaign = Campaign::where('name', 'Single Contact Campaign')->first();
        $this->assertNotNull($campaign);
        $this->assertEquals(1, $campaign->broadcastLists()->count());
    }
}
