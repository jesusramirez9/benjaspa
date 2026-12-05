<?php

namespace App\Http\Requests;

use App\Rules\PeruMobile;

class StoreLeadRequest extends BenyaFormRequest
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
            'phone' => ['required', new PeruMobile],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'phone.required' => 'Escribe tu número de WhatsApp.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'nombre', 'phone' => 'WhatsApp'];
    }
}
