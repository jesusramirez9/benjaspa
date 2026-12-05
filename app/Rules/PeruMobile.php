<?php

namespace App\Rules;

use App\Support\Phone;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Celular peruano: 9 dígitos que empiezan con 9 (acepta espacios y prefijo 51).
 */
class PeruMobile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $digits = Phone::digits((string) $value);

        if (strlen($digits) === 11 && str_starts_with($digits, '51')) {
            $digits = substr($digits, 2);
        }

        if (! preg_match('/^9\d{8}$/', $digits)) {
            $fail('El número de :attribute debe tener 9 dígitos y empezar con 9.');
        }
    }
}
