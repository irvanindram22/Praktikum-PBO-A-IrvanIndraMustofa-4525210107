<?php

namespace App\Domain\Accounts;

abstract class UserAccount
{
    public function __construct(
        protected readonly int $id,
        protected readonly string $name,
        protected readonly string $email,
    ) {}

    abstract public function getRole(): string;

    /** @return list<string> */
    abstract public function getPermissions(): array;

    public function canManageRental(): bool
    {
        return in_array('rentals.manage', $this->getPermissions(), true);
    }
}