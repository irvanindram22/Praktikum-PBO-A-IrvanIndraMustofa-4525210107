<?php

namespace App\Domain\Rentals;

use InvalidArgumentException;

final class Rental
{
    /** @var list<RentalDetail> */
    private array $details = [];

    public function __construct(
        public readonly int $customerId,
        public readonly \DateTimeImmutable $startsAt,
        public readonly \DateTimeImmutable $endsAt,
    ) {
        if ($endsAt <= $startsAt) {
            throw new InvalidArgumentException('Waktu selesai harus setelah waktu mulai.');
        }
    }

    public function addDetail(RentalDetail $detail): void
    {
        if ($detail->durationHours < 1 || $detail->subtotal < 0) {
            throw new InvalidArgumentException('Detail penyewaan tidak valid.');
        }
        $this->details[] = $detail;
    }

    /** @return list<RentalDetail> */
    public function details(): array { return $this->details; }

    public function total(): int
    {
        return array_sum(array_map(fn (RentalDetail $d) => $d->subtotal, $this->details));
    }
}
