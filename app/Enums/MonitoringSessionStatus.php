<?php

namespace App\Enums;

enum MonitoringSessionStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Stopped = 'stopped';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Active => 'Berlangsung',
            self::Stopped => 'Dihentikan',
            self::Expired => 'Kedaluwarsa',
        };
    }

    /** Status yang menghalangi sesi baru untuk perangkat yang sama. */
    public function isOpen(): bool
    {
        return $this === self::Pending || $this === self::Active;
    }
}
