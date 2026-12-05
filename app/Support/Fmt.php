<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * Formatos de la interfaz en español (Perú).
 */
class Fmt
{
    public const MONTHS = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    public const MONTHS_SHORT = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    public const WEEKDAYS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];

    public static function money(float|int|string|null $amount): string
    {
        return 'S/ '.number_format((float) $amount, 2, '.', ',');
    }

    /**
     * Número sin decimales innecesarios: 82 · 81.2.
     */
    public static function number(float|int|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.');
    }

    public static function dateShort(DateTimeInterface|string $date): string
    {
        $d = self::carbon($date);

        return $d->day.' '.self::MONTHS_SHORT[$d->month - 1];
    }

    public static function dateLong(DateTimeInterface|string $date): string
    {
        $d = self::carbon($date);

        return self::WEEKDAYS[$d->dayOfWeek].' '.$d->day.' de '.self::MONTHS[$d->month - 1];
    }

    public static function dateFull(DateTimeInterface|string $date): string
    {
        $d = self::carbon($date);

        return $d->day.' de '.self::MONTHS[$d->month - 1].' de '.$d->year;
    }

    public static function monthShort(DateTimeInterface|string $date): string
    {
        return self::MONTHS_SHORT[self::carbon($date)->month - 1];
    }

    public static function weekday(DateTimeInterface|string $date): string
    {
        return self::WEEKDAYS[self::carbon($date)->dayOfWeek];
    }

    private static function carbon(DateTimeInterface|string $date): Carbon
    {
        return Carbon::parse($date);
    }
}
