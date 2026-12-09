<?php

namespace App\Services\Calculators;

use App\Contracts\RentalCalculatorInterface;
use InvalidArgumentException;

final class DailyRentalCalculator implements RentalCalculatorInterface
{
    public function calculateTotal(int $rate, int $duration): int
    {
        if ($rate < 0 || $duration < 1) throw new InvalidArgumentException('Tarif atau durasi tidak valid.');
        return $rate * $duration;
    }

    public function calculateDuration(\DateTimeInterface $start, \DateTimeInterface $end): int
    {
        $seconds = $end->getTimestamp() - $start->getTimestamp();
        if ($seconds <= 0) throw new InvalidArgumentException('Rentang waktu tidak valid.');
        return (int) ceil($seconds / 86400);
    }
}
