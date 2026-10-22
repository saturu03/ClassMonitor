<?php

namespace App\Enums;

enum ClassroomRole: string
{
    case Owner = 'owner';
    case Teacher = 'teacher';
    case Observer = 'observer';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Pemilik',
            self::Teacher => 'Guru',
            self::Observer => 'Pengamat',
        };
    }

    /** Guru yang boleh memulai pemantauan pada kelas ini. */
    public function canMonitor(): bool
    {
        return $this !== self::Observer;
    }
}
