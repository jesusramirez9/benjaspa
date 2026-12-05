<?php

namespace App\Actions\Fortify;

use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Contraseña de mínimo 8 caracteres (opcionalmente con confirmación).
     *
     * @return list<string|Password>
     */
    protected function passwordRules(bool $confirmed = false): array
    {
        $rules = ['required', 'string', Password::min(8)];

        if ($confirmed) {
            $rules[] = 'confirmed';
        }

        return $rules;
    }
}
