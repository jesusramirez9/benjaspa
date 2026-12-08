<?php

namespace App\Http\Requests;

use App\Enums\ComplaintType;
use App\Models\Complaint;
use App\Rules\PeruMobile;
use Illuminate\Validation\Rule;

class StoreComplaintRequest extends BenyaFormRequest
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
            'name' => ['required', 'string', 'max:160'],
            'document_type' => ['required', Rule::in(array_keys(Complaint::DOCUMENT_TYPES))],
            'document_number' => ['required', 'alpha_num:ascii', 'between:6,15'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', new PeruMobile],
            'email' => ['required', 'email', 'max:255'],
            'is_minor' => ['boolean'],
            'guardian_name' => ['nullable', 'required_if_accepted:is_minor', 'string', 'max:160'],
            'item_type' => ['required', Rule::in(array_keys(Complaint::ITEM_TYPES))],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'item_description' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(ComplaintType::class)],
            'detail' => ['required', 'string', 'max:3000'],
            'request' => ['required', 'string', 'max:1000'],
            'accepts_privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'document_number.alpha_num' => 'El número de documento solo debe tener letras y números.',
            'document_number.between' => 'El número de documento debe tener entre 6 y 15 caracteres.',
            'guardian_name.required_if_accepted' => 'Si eres menor de edad, escribe el nombre de tu padre, madre o apoderado.',
            'type.required' => 'Indica si es un reclamo o una queja.',
            'accepts_privacy.accepted' => 'Debes aceptar la Política de privacidad para registrar tu reclamo.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre completo',
            'document_type' => 'tipo de documento',
            'document_number' => 'número de documento',
            'address' => 'domicilio',
            'phone' => 'teléfono',
            'email' => 'correo',
            'guardian_name' => 'padre, madre o apoderado',
            'item_type' => 'tipo de bien',
            'amount' => 'monto reclamado',
            'item_description' => 'descripción',
            'type' => 'tipo',
            'detail' => 'detalle',
            'request' => 'pedido',
        ];
    }
}
