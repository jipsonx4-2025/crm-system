<?php

namespace App\Services\ContactSources;

use App\Models\Lead;
use App\Services\Contracts\ContactSourceInterface;

class LeadContactSource implements ContactSourceInterface
{
    protected Lead $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function getContactData(): array
    {
        // Determine best name to use (contact_person or firstname/lastname)
        $firstName = $this->lead->firstname;
        $lastName = $this->lead->lastname;
        
        // If contact_person is set and firstname is not, try to parse it
        if (empty($firstName) && !empty($this->lead->contact_person)) {
            $nameParts = explode(' ', $this->lead->contact_person, 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';
        }

        // If business lead, use company name in metadata
        $isBusiness = $this->lead->business == '1' || $this->lead->business === true;
        
        return [
            'first_name' => $firstName ?: ($isBusiness ? 'Business' : 'Unknown'),
            'last_name'  => $lastName ?: ($isBusiness ? 'Contact' : 'Lead'),
            'email'      => $this->lead->email,
            'phone'      => $this->lead->phone,
            'metadata'   => [
                'lead_id' => $this->lead->id,
                'lead_status' => $this->lead->status,
                'lead_activity' => $this->lead->activity,
                'account_id' => $this->lead->account_id,
                'organisation_id' => $this->lead->organisation_id,
                'team_id' => $this->lead->team_id,
                'is_business' => $isBusiness,
                'company_name' => $this->lead->company_name,
                'contact_person' => $this->lead->contact_person,
                'address' => $this->lead->full_address,
                'birthdate' => $this->lead->birthdate?->toDateString(),
                'gender' => $this->lead->gender,
                'planned_date' => $this->lead->planned_date?->toDateString(),
                'planned_duration' => $this->lead->planned_duration,
                'source' => 'lead_creation',
                'raw_data' => $this->lead->data,
            ],
        ];
    }

    public function getSourceType(): string
    {
        return 'lead';
    }

    public function getSourceId(): ?int
    {
        return $this->lead->id;
    }
}