<?php

namespace App\Enums;

enum ServiceCategory: string
{
    case Corporal = 'corporal';
    case Pack = 'pack';
    case Facial = 'facial';
    case Makeup = 'makeup';

    public function label(): string
    {
        return match ($this) {
            self::Corporal => 'Tratamientos corporales',
            self::Pack => 'Packs reductores',
            self::Facial => 'Facial',
            self::Makeup => 'Studio Makeup',
        };
    }
}
