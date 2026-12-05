<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Por confirmar',
            self::Confirmed => 'Confirmada',
            self::Done => 'Realizada',
            self::Cancelled => 'Cancelada',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Confirmed, self::Done => 'ok',
            self::Pending => 'warn',
            self::Cancelled => 'muted',
        };
    }

    /**
     * @return list<self>
     */
    public static function upcoming(): array
    {
        return [self::Pending, self::Confirmed];
    }
}
