<?php

namespace App\Enums;

enum InquiryStatus: string
{
    case New = 'new';
    case Read = 'read';
    case Answered = 'answered';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Nueva',
            self::Read => 'Leída',
            self::Answered => 'Respondida',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Answered => 'ok',
            default => 'warn',
        };
    }
}
