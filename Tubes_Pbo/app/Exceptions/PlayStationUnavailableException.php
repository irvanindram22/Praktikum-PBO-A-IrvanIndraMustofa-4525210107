<?php

namespace App\Exceptions;

use RuntimeException;

class PlayStationUnavailableException extends RuntimeException
{
    public function __construct(public readonly int $playStationId)
    {
        parent::__construct("Unit PlayStation {$playStationId} tidak tersedia.");
    }
}
