<?php

namespace App\Enums;

enum Role: string
{
    case Client = 'client';
    case Staff = 'staff';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Client => 'Clienta',
            self::Staff => 'Personal del spa',
            self::Admin => 'Administración',
        };
    }

    public function isStaff(): bool
    {
        return $this === self::Staff || $this === self::Admin;
    }
}
