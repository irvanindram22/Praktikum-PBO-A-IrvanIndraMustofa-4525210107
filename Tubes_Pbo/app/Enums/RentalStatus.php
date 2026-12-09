<?php

namespace App\Enums;

enum RentalStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function isActive(): bool
    {
        return in_array($this, [self::CONFIRMED, self::ONGOING], true);
    }

    public function canBeCancelled(): bool
    {
        return $this === self::PENDING || $this === self::CONFIRMED;
    }

    public function canBeCompleted(): bool
    {
        return $this === self::ONGOING;
    }

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::PENDING => in_array($next, [self::CONFIRMED, self::CANCELLED], true),
            self::CONFIRMED => in_array($next, [self::ONGOING, self::CANCELLED], true),
            self::ONGOING => $next === self::COMPLETED,
            self::COMPLETED, self::CANCELLED => false,
        };
    }
}
