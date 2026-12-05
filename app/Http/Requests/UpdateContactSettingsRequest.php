<?php

namespace App\Http\Requests;

use App\Rules\PeruMobile;

class UpdateContactSettingsRequest extends BenyaFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'form.whatsapp_primary' => ['required', new PeruMobile],
            'form.whatsapp_secondary' => ['nullable', new PeruMobile],
            'form.phone' => ['nullable', 'regex:/^[\d\s\-]{6,12}$/'],
            'form.address' => ['nullable', 'string', 'max:255'],
            'form.address_reference' => ['nullable', 'string', 'max:255'],
            'form.hours_weekdays' => ['nullable', 'string', 'max:80'],
            'form.hours_saturday' => ['nullable', 'string', 'max:80'],
            'form.hours_sunday' => ['nullable', 'string', 'max:80'],
            'form.show_christmas_promo' => ['boolean'],
            'form.show_makeup' => ['boolean'],
            'form.show_welcome_popup' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'form.whatsapp_primary.required' => 'El WhatsApp principal es obligatorio.',
            'form.phone.regex' => 'El teléfono fijo solo debe tener números.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'form.whatsapp_primary' => 'WhatsApp principal',
            'form.whatsapp_secondary' => 'WhatsApp secundario',
            'form.phone' => 'teléfono fijo',
            'form.address' => 'dirección',
            'form.address_reference' => 'referencia',
            'form.hours_weekdays' => 'horario de lunes a viernes',
            'form.hours_saturday' => 'horario del sábado',
            'form.hours_sunday' => 'horario del domingo',
        ];
    }
}
