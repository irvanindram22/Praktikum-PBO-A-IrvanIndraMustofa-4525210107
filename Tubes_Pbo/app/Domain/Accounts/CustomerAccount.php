<?php

namespace App\Domain\Accounts;

final class CustomerAccount extends UserAccount
{
    public function getRole(): string { return 'customer'; }

    public function getPermissions(): array
    {
        return ['rentals.create', 'rentals.view-own', 'payments.create', 'profile.update'];
    }
}
