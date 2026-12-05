<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends BenyaFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isClient() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'serviceId' => ['required', 'integer', Rule::exists(Service::class, 'id')->where('is_active', true)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', Rule::in(config('benya.times'))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'serviceId.required' => 'Elige un tratamiento.',
            'serviceId.exists' => 'Elige un tratamiento válido.',
            'date.required' => 'Elige una fecha.',
            'date.after_or_equal' => 'La fecha debe ser hoy o posterior.',
            'time.in' => 'Elige una hora válida.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['serviceId' => 'tratamiento', 'date' => 'fecha', 'time' => 'hora'];
    }
}
