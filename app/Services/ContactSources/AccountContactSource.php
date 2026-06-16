<?php

namespace App\Services\ContactSources;

use App\Models\Account;
use App\Services\Contracts\ContactSourceInterface;

class AccountContactSource implements ContactSourceInterface
{
    protected Account $account;

    public function __construct(Account $account)
    {
        $this->account = $account;
    }

    public function getContactData(): array
    {
        return [
            'first_name' => $this->account->contact_first_name,
            'last_name'  => $this->account->contact_last_name,
            'email'      => $this->account->email,
            'phone'      => $this->account->phone,
            'metadata'   => [
                'account_name' => $this->account->name,
                'website' => $this->account->website,
                'source' => 'account_creation'
            ],
        ];
    }

    public function getSourceType(): string
    {
        return 'account';
    }

    public function getSourceId(): ?int
    {
        return $this->account->id;
    }
}