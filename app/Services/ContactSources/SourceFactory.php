<?php

namespace App\Services\ContactSources;

use App\Services\Contracts\ContactSourceInterface;
use InvalidArgumentException;

class SourceFactory
{
    public function make(string $type, $model): ContactSourceInterface
    {
        return match ($type) {
            'account' => new AccountContactSource($model),
            'lead'    => new LeadContactSource($model),
            default   => throw new InvalidArgumentException("Unsupported source type: {$type}"),
        };
    }
}