<?php

namespace Tests\Unit;

use App\Models\Account;
use App\Models\Contact;
use App\Models\Lead;
use App\Services\ContactService;
use App\Services\ContactSources\AccountContactSource;
use App\Services\ContactSources\LeadContactSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ContactService $contactService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->contactService = new ContactService();
    }

    /** @test */
    public function test_it_creates_contact_from_account_source()
    {
        $account = Account::factory()->create([
            'contact_first_name' => 'John',
            'contact_last_name' => 'Doe',
            'email' => 'john.doe@example.com',
        ]);

        $source = new AccountContactSource($account);
        $contact = $this->contactService->createFromSource($source);

        $this->assertInstanceOf(Contact::class, $contact);
        $this->assertEquals('john.doe@example.com', $contact->email);
        $this->assertEquals('John', $contact->first_name);
        $this->assertEquals('Doe', $contact->last_name);
        $this->assertEquals('account', $contact->source_type);
        $this->assertEquals($account->id, $contact->source_id);
    }

    /** @test */
    public function test_it_creates_contact_from_lead_source()
    {
        $lead = Lead::factory()->create([
            'firstname' => 'Jane',  
            'lastname' => 'Smith',  
            'email' => 'jane.smith@example.com',
        ]);
    
        $source = new LeadContactSource($lead);
        $contact = $this->contactService->createFromSource($source);
    
        $this->assertEquals('jane.smith@example.com', $contact->email);
        $this->assertEquals('Jane', $contact->first_name);
        $this->assertEquals('lead', $contact->source_type);
    }

    /** @test */
    public function test_it_updates_existing_contact_by_email()
    {
        // Create existing contact
        Contact::factory()->create([
            'email' => 'existing@example.com',
            'first_name' => 'Old Name',
            'last_name' => 'Old Last',
        ]);

        // Create account with same email
        $account = Account::factory()->create([
            'email' => 'existing@example.com',
            'contact_first_name' => 'New Name',
            'contact_last_name' => 'New Last',
        ]);

        $source = new AccountContactSource($account);
        $contact = $this->contactService->createFromSource($source);

        $this->assertEquals('New Name', $contact->first_name);
        $this->assertEquals('New Last', $contact->last_name);
        $this->assertEquals(1, Contact::count()); // Still only 1 contact
    }

    /** @test */
    public function test_it_finds_contact_by_email()
    {
        $contact = Contact::factory()->create([
            'email' => 'findme@example.com'
        ]);

        $found = $this->contactService->findByEmail('findme@example.com');

        $this->assertNotNull($found);
        $this->assertEquals($contact->id, $found->id);
    }

    /** @test */
    public function test_it_returns_null_for_non_existent_email()
    {
        $found = $this->contactService->findByEmail('nonexistent@example.com');
        $this->assertNull($found);
    }
}