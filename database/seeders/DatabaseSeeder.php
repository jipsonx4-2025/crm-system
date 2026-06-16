<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Contact;
use App\Models\Lead;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 accounts
        $accounts = Account::factory(5)->create();
        
        foreach ($accounts as $account) {
            // Create contact for each account
            Contact::create([
                'first_name' => $account->contact_first_name,
                'last_name' => $account->contact_last_name,
                'email' => $account->email,
                'phone' => $account->phone,
                'source_type' => 'account',
                'source_id' => $account->id,
                'metadata' => ['account_name' => $account->name]
            ]);
            
            // Create 5-10 leads per account
            $leads = Lead::factory(rand(5, 10))->create([
                'account_id' => $account->id
            ]);
            
            // Create contacts for leads that have emails
            foreach ($leads as $lead) {
                if ($lead->email) {
                    Contact::create([
                        'first_name' => $lead->firstname ?: ($lead->business ? 'Business' : 'Unknown'),
                        'last_name' => $lead->lastname ?: ($lead->business ? 'Contact' : 'Lead'),
                        'email' => $lead->email,
                        'phone' => $lead->phone,
                        'source_type' => 'lead',
                        'source_id' => $lead->id,
                        'metadata' => [
                            'lead_status' => $lead->status,
                            'is_business' => $lead->business == '1',
                            'company_name' => $lead->company_name
                        ]
                    ]);
                }
            }
        }
        
        // Mark some leads as completed
        Lead::inRandomOrder()->limit(5)->get()->each(function ($lead) {
            $lead->update([
                'completed_at' => now(),
                'status' => 'completed'
            ]);
        });
    }
}