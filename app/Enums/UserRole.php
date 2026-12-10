<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Teacher = 'teacher';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Petugas => 'Petugas',
            self::Teacher => 'Guru',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function isPetugas(): bool
    {
        return $this === self::Petugas;
    }
}
