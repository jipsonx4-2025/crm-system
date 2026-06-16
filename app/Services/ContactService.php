<?php

namespace App\Services;

use App\Models\Contact;
use App\Services\Contracts\ContactSourceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function createFromSource(ContactSourceInterface $source): Contact
    {
        $data = $source->getContactData();
        $sourceType = $source->getSourceType();
        $sourceId = $source->getSourceId();

        return DB::transaction(function () use ($data, $sourceType, $sourceId) {
            $contact = Contact::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'source_type' => $sourceType,
                    'source_id' => $sourceId,
                ])
            );

            Log::info('Contact created/updated', [
                'contact_id' => $contact->id,
                'source' => $sourceType,
                'email' => $contact->email
            ]);

            return $contact;
        });
    }

    public function findByEmail(string $email): ?Contact
    {
        return Contact::where('email', $email)->first();
    }

    public function getAllContacts()
    {
        return Contact::latest()->paginate(15);
    }
}