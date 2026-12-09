<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientPaymentException extends RuntimeException
{
    public function __construct(
        public readonly int $bill,
        public readonly int $paid,
    ) {
        parent::__construct("Pembayaran {$paid} belum memenuhi tagihan {$bill}.");
    }
}
