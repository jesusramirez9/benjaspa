<?php

namespace App\Support;

use App\Models\Measurement;
use Illuminate\Support\Collection;

/**
 * Diferencias de medidas entre el primer y el último registro.
 */
class ProgressStats
{
    /**
     * @param  Collection<int, Measurement>  $measurements  ordenadas de la más antigua a la más reciente
     * @return list<array{label: string, diff: string, start: string, now: string}>
     */
    public static function from(Collection $measurements): array
    {
        $first = $measurements->first();
        $last = $measurements->last();

        return array_map(function (array $f) use ($first, $last): array {
            [$field, $label, $unit] = $f;

            if (! $first || $first->{$field} === null || $last->{$field} === null) {
                return ['label' => $label, 'diff' => '—', 'start' => '—', 'now' => '—'];
            }

            $diff = round((float) $last->{$field} - (float) $first->{$field}, 1);
            $sign = $diff > 0 ? '+' : ($diff < 0 ? '−' : '');

            return [
                'label' => $label,
                'diff' => $sign.Fmt::number(abs($diff)).' '.$unit,
                'start' => Fmt::number($first->{$field}).' '.$unit,
                'now' => Fmt::number($last->{$field}).' '.$unit,
            ];
        }, [['waist', 'Cintura', 'cm'], ['abdomen', 'Abdomen', 'cm'], ['weight', 'Peso', 'kg']]);
    }
}
