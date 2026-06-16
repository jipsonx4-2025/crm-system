<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        $isBusiness = $this->faker->boolean(30);
        
        return [
            'account_id' => 1, // Will be overridden
            'organisation_id' => null,
            'team_id' => null,
            'activity' => $this->faker->randomElement(['Call', 'Meeting', 'Demo', 'Follow-up']),
            'status' => $this->faker->randomElement(['new', 'contacted', 'qualified', 'lost', 'pending']),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'firstname' => $isBusiness ? null : $this->faker->firstName,
            'lastname' => $isBusiness ? null : $this->faker->lastName,
            'postcode' => $this->faker->postcode,
            'housenumber' => $this->faker->buildingNumber,
            'suffix' => $this->faker->optional()->randomElement(['A', 'B', 'C']),
            'streetname' => $this->faker->streetName,
            'city' => $this->faker->city,
            'country' => 'NL',
            'birthdate' => $this->faker->optional()->date(),
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'business' => $isBusiness ? '1' : '0',
            'company_name' => $isBusiness ? $this->faker->company : null,
            'contact_person' => $isBusiness ? $this->faker->name : null,
            'data' => json_encode(['source' => 'api', 'campaign' => $this->faker->word]),
            'attachments' => null,
            'history' => null,
            'created_by' => 1,
            'created_ip' => $this->faker->ipv4,
            'planned_user_id' => null,
            'planned_date' => $this->faker->optional()->dateTimeBetween('now', '+1 month'),
            'planned_by' => null,
            'planned_at' => null,
            'planned_from' => null,
            'planned_to' => null,
            'planned_duration' => $this->faker->optional()->numberBetween(15, 240),
            'completed_at' => null,
            'completed_team_id' => null,
            'completed_by' => null,
            'started_at' => null,
        ];
    }
    
    // State for completed leads
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'completed_at' => now(),
            'status' => 'completed',
            'started_at' => now()->subDays(rand(1, 30)),
        ]);
    }
    
    // State for business leads
    public function business(): static
    {
        return $this->state(fn (array $attributes) => [
            'business' => '1',
            'firstname' => null,
            'lastname' => null,
            'company_name' => $this->faker->company,
            'contact_person' => $this->faker->name,
        ]);
    }
}