<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadContactTest extends TestCase
{
    use RefreshDatabase;

    protected Account $account;

    protected function setUp(): void
    {
        parent::setUp();
        $this->account = Account::factory()->create();
    }

    /** @test */
    public function test_creating_b2c_lead_automatically_creates_contact()
    {
        $leadData = [
            'account_id' => $this->account->id,
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '0612345678',
            'gender' => 'male',
            'status' => 'new',
            'activity' => 'Initial contact',
            'city' => 'Amsterdam',
            'postcode' => '1012AB',
            'business' => '0',
        ];

        $response = $this->postJson('/api/leads', $leadData);

        $response->assertStatus(201);
        
        // Assert contact was created
        $this->assertDatabaseHas('contacts', [
            'email' => 'john.doe@example.com',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'source_type' => 'lead',
        ]);
        
        // Assert lead was created with correct data
        $this->assertDatabaseHas('leads', [
            'email' => 'john.doe@example.com',
            'firstname' => 'John',
            'lastname' => 'Doe',
            'business' => '0',
        ]);
    }

    /** @test */
    public function test_creating_b2b_lead_uses_company_name_in_contact_metadata()
    {
        $leadData = [
            'account_id' => $this->account->id,
            'email' => 'info@company.com',
            'phone' => '0201234567',
            'business' => '1',
            'company_name' => 'Acme Corporation',
            'contact_person' => 'Jane Smith',
            'status' => 'qualified',
        ];

        $response = $this->postJson('/api/leads', $leadData);

        $response->assertStatus(201);
        
        $contact = \App\Models\Contact::where('email', 'info@company.com')->first();
        $this->assertNotNull($contact);
        
        // Should use contact_person name or fallback to "Business Contact"
        $this->assertEquals('Jane', $contact->first_name);
        $this->assertEquals('Smith', $contact->last_name);
        
        // Check metadata contains business info
        $this->assertTrue($contact->metadata['is_business']);
        $this->assertEquals('Acme Corporation', $contact->metadata['company_name']);
    }

    /** @test */
    public function test_lead_without_email_does_not_create_contact()
    {
        $leadData = [
            'account_id' => $this->account->id,
            'firstname' => 'John',
            'lastname' => 'Doe',
            'phone' => '0612345678',
            // No email provided
        ];

        $response = $this->postJson('/api/leads', $leadData);

        $response->assertStatus(201);
        
        // Contact should NOT be created
        $this->assertDatabaseCount('contacts', 0);
    }

    /** @test */
    /** @test */
    public function test_updating_lead_status_updates_contact_metadata()
    {
        $account = Account::factory()->create();
        
        // Create lead first
        $lead = Lead::factory()->create([
            'account_id' => $account->id,
            'email' => 'update@example.com',
            'status' => 'new',
        ]);
        
        // Create contact for this lead (simulate the auto-creation)
        $source = new \App\Services\ContactSources\LeadContactSource($lead);
        $service = new \App\Services\ContactService();
        $service->createFromSource($source);
        
        // Update lead status
        $response = $this->putJson("/api/leads/{$lead->id}", [
            'status' => 'qualified'
        ]);
        
        $response->assertStatus(200);
        
        // Contact metadata should be updated with new status
        $contact = \App\Models\Contact::where('email', 'update@example.com')->first();
        $this->assertNotNull($contact, 'Contact not found');
        $this->assertEquals('qualified', $contact->metadata['lead_status']);
    }

    /** @test */
    public function test_it_can_filter_leads_by_status()
    {
        Lead::factory()->create(['account_id' => $this->account->id, 'status' => 'new']);
        Lead::factory()->create(['account_id' => $this->account->id, 'status' => 'contacted']);
        Lead::factory()->create(['account_id' => $this->account->id, 'status' => 'qualified']);

        $response = $this->getJson('/api/leads?status=new');
        
        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('new', $response->json('data.0.status'));
    }

    /** @test */
    public function test_it_can_complete_a_lead()
    {
        $lead = Lead::factory()->create(['account_id' => $this->account->id]);
        
        $response = $this->postJson("/api/leads/{$lead->id}/complete");
        
        $response->assertStatus(200);
        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'completed_at' => now()->toDateTimeString(),
            'status' => 'completed'
        ]);
    }

    /** @test */
    public function test_it_validates_required_fields()
    {
        $response = $this->postJson('/api/leads', []);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['account_id']);
    }

    /** @test */
    public function test_it_prevents_duplicate_lead_emails()
    {
        // Create first lead
        Lead::factory()->create([
            'account_id' => $this->account->id,
            'email' => 'duplicate@example.com'
        ]);
        
        // Try to create second lead with same email
        $response = $this->postJson('/api/leads', [
            'account_id' => $this->account->id,
            'email' => 'duplicate@example.com',
            'firstname' => 'Another',
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }
}