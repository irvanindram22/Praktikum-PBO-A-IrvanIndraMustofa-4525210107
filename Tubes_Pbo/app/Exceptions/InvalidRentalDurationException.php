<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidRentalDurationException extends RuntimeException
{
    public function __construct(public readonly int $duration)
    {
        parent::__construct("Durasi penyewaan {$duration} jam tidak valid.");
    }
}
