<?php

namespace App\Http\Requests;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\ClientProfile;
use App\Models\User;
use Illuminate\Validation\Rule;

class RegisterClientRequest extends BenyaFormRequest
{
    use PasswordValidationRules;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'phone' => ['required', 'regex:/^9\d{8}$/'],
            'password' => $this->passwordRules(),
            'referral_code' => ['nullable', 'string', 'max:30', Rule::exists(ClientProfile::class, 'referral_code')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre y apellido.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Escribe un correo válido.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'phone.required' => 'Escribe tu número de WhatsApp.',
            'phone.regex' => 'El WhatsApp debe tener 9 dígitos y empezar con 9.',
            'password.required' => 'Crea una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'referral_code.exists' => 'El código de referido no es válido.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre y apellido',
            'email' => 'correo',
            'phone' => 'WhatsApp',
            'password' => 'contraseña',
            'referral_code' => 'código de referido',
        ];
    }
}
