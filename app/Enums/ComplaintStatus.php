<?php

namespace App\Enums;

enum ComplaintStatus: string
{
    case Pending = 'pending';
    case Answered = 'answered';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Answered => 'Respondido',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Answered => 'ok',
            self::Pending => 'warn',
        };
    }
}
