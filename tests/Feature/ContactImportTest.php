<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ContactImportTest extends TestCase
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

    public function test_contact_csv_import_successfully(): void
    {
        $csvContent = "First Name,Last Name,Phone Number\nJohn,Doe,15551234567\nJane,Smith,15559876543";
        $file = UploadedFile::fake()->createWithContent('contacts.csv', $csvContent);

        $response = $this->actingAs($this->user)
            ->post('/contacts/import', [
                'csv_file' => $file,
            ]);

        $response->assertRedirect('/contacts');
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('contacts', [
            'phone_number' => '15551234567',
            'first_name' => 'John',
        ]);
        $this->assertDatabaseHas('contacts', [
            'phone_number' => '15559876543',
            'first_name' => 'Jane',
        ]);
    }

    public function test_invalid_file_extension_shows_validation_error(): void
    {
        $file = UploadedFile::fake()->create('contacts.pdf', 100);

        $response = $this->actingAs($this->user)
            ->post('/contacts/import', [
                'csv_file' => $file,
            ]);

        $response->assertSessionHasErrors('csv_file');
    }
}
