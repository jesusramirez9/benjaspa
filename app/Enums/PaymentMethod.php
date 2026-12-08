<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Yape = 'yape';
    case Plin = 'plin';
    case Cash = 'cash';
    case Card = 'card';
    case Club = 'club';

    public function label(): string
    {
        return match ($this) {
            self::Yape => 'Yape',
            self::Plin => 'Plin',
            self::Cash => 'Efectivo',
            self::Card => 'Tarjeta',
            self::Club => 'Club Benja',
        };
    }
}
