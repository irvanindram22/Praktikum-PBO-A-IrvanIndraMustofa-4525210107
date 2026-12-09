<?php

namespace App\Domain\Accounts;

final class AdminAccount extends UserAccount
{
    public function getRole(): string { return 'admin'; }

    public function getPermissions(): array
    {
        return ['rentals.manage', 'payments.verify', 'returns.process', 'catalog.manage', 'reports.view'];
    }
}
