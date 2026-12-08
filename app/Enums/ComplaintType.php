<?php

namespace App\Enums;

enum ComplaintType: string
{
    case Claim = 'claim';
    case Complaint = 'complaint';

    public function label(): string
    {
        return match ($this) {
            self::Claim => 'Reclamo',
            self::Complaint => 'Queja',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Claim => 'Disconformidad relacionada a los productos o servicios.',
            self::Complaint => 'Disconformidad no relacionada a los productos o servicios; o malestar o descontento respecto a la atención al público.',
        };
    }
}
