<?php

namespace App\Support;

class Phone
{
    public static function digits(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value) ?? '';
    }

    /**
     * Normaliza un celular peruano a "51" + 9 dígitos.
     */
    public static function normalize(?string $value): ?string
    {
        $digits = self::digits($value);

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '51')) {
            return $digits;
        }

        return '51'.substr($digits, -9);
    }

    /**
     * Agrupa el número para mostrarlo: 949 836 018 · 313 9738 · +51 987 654 321.
     */
    public static function format(?string $value): string
    {
        $digits = self::digits($value);

        return match (true) {
            strlen($digits) === 11 && str_starts_with($digits, '51') => '+51 '.self::format(substr($digits, 2)),
            strlen($digits) === 9 => preg_replace('/(\d{3})(\d{3})(\d{3})/', '$1 $2 $3', $digits),
            strlen($digits) === 7 => preg_replace('/(\d{3})(\d{4})/', '$1 $2', $digits),
            default => (string) $value,
        };
    }
}
