<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_account_creates_contact()
    {
        // Create an account via API
        $response = $this->postJson('/api/accounts', [
            'name' => 'Test Company',
            'contact_first_name' => 'John',
            'contact_last_name' => 'Doe',
            'email' => 'john@test.com',
            'phone' => '1234567890',
        ]);

        $response->assertStatus(201);
        
        // Check that contact was created
        $this->assertDatabaseHas('contacts', [
            'email' => 'john@test.com',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'source_type' => 'account',
        ]);
    }

    public function test_creating_account_with_invalid_data_fails()
    {
        $response = $this->postJson('/api/accounts', [
            'name' => 'Test',
            'email' => 'invalid-email'
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('contacts', 0);
    }
}