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
            'form.instagram_url' => ['nullable', 'url:https', 'max:255'],
            'form.facebook_url' => ['nullable', 'url:https', 'max:255'],
            'form.tiktok_url' => ['nullable', 'url:https', 'max:255'],
            'form.business_name' => ['nullable', 'string', 'max:160'],
            'form.ruc' => ['nullable', 'regex:/^(10|15|16|17|20)\d{9}$/'],
            'form.legal_email' => ['nullable', 'email', 'max:255'],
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
            'form.instagram_url.url' => 'Pega el enlace completo de Instagram (empieza con https://).',
            'form.facebook_url.url' => 'Pega el enlace completo de Facebook (empieza con https://).',
            'form.tiktok_url.url' => 'Pega el enlace completo de TikTok (empieza con https://).',
            'form.ruc.regex' => 'El RUC debe tener 11 dígitos y empezar con 10, 15, 16, 17 o 20.',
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
            'form.business_name' => 'razón social',
            'form.legal_email' => 'correo para reclamos',
        ];
    }
}
