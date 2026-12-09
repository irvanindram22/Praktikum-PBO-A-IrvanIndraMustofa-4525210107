<?php

namespace App\Contracts;

interface RentalCalculatorInterface
{
    public function calculateTotal(int $rate, int $duration): int;
    public function calculateDuration(\DateTimeInterface $start, \DateTimeInterface $end): int;
}
