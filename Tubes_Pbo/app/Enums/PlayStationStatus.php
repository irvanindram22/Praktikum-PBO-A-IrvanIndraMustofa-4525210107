<?php

namespace App\Enums;

enum PlayStationStatus: string
{
    case AVAILABLE = 'available';
    case RENTED = 'rented';
    case MAINTENANCE = 'maintenance';
    case INACTIVE = 'inactive';
}
