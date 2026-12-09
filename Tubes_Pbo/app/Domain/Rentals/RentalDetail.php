<?php

namespace App\Domain\Rentals;

final class RentalDetail
{
    public function __construct(
        public readonly int $playStationId,
        public readonly int $durationHours,
        public readonly int $hourlyRate,
        public readonly int $subtotal,
    ) {}
}
