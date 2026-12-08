<?php

namespace App\Http\Requests;

use App\Rules\PeruMobile;

class StoreInquiryRequest extends BenyaFormRequest
{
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
            'phone' => ['nullable', 'required_without:email', new PeruMobile],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'service' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
            'accepts_privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Completa tu nombre, un WhatsApp o correo y tu mensaje.',
            'accepts_privacy.accepted' => 'Debes aceptar la Política de privacidad.',
            'phone.required_without' => 'Completa tu nombre, un WhatsApp o correo y tu mensaje.',
            'email.required_without' => 'Completa tu nombre, un WhatsApp o correo y tu mensaje.',
            'message.required' => 'Completa tu nombre, un WhatsApp o correo y tu mensaje.',
            'email.email' => 'Escribe un correo válido.',
            'message.max' => 'Tu mensaje es muy largo (máximo 2000 caracteres).',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'nombre', 'phone' => 'WhatsApp', 'email' => 'correo', 'service' => 'servicio', 'message' => 'mensaje'];
    }
}
