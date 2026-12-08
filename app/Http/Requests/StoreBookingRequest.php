<?php

namespace App\Http\Requests;

use App\Models\Service;
use App\Rules\PeruMobile;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends BenyaFormRequest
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
            'service' => ['required', Rule::exists(Service::class, 'key')->where('is_active', true)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', Rule::in(config('benya.times'))],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', new PeruMobile],
            'accepts_privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service.required' => 'Elige un tratamiento.',
            'service.exists' => 'Elige un tratamiento válido.',
            'date.required' => 'Elige una fecha.',
            'date.after_or_equal' => 'La fecha debe ser hoy o posterior.',
            'time.in' => 'Elige una hora válida.',
            'name.required' => 'Escribe tu nombre.',
            'accepts_privacy.accepted' => 'Debes aceptar la Política de privacidad.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['service' => 'tratamiento', 'date' => 'fecha', 'time' => 'hora', 'name' => 'nombre', 'phone' => 'WhatsApp'];
    }
}
