<?php

namespace App\Services\Contracts;

interface ContactSourceInterface
{
    public function getContactData(): array;
    public function getSourceType(): string;
    public function getSourceId(): ?int;
}