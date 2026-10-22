<?php

namespace App\Enums;

enum DeviceStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Disabled = 'disabled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Persetujuan',
            self::Approved => 'Disetujui',
            self::Disabled => 'Dinonaktifkan',
        };
    }

    public function isApproved(): bool
    {
        return $this === self::Approved;
    }
}
