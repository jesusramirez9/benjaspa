<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Validation\Rule;

class RegisterSessionRequest extends BenyaFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'serviceId' => ['required', 'integer', Rule::exists(Service::class, 'id')],
            'waist' => ['nullable', 'numeric', 'between:30,250'],
            'abdomen' => ['nullable', 'numeric', 'between:30,250'],
            'weight' => ['nullable', 'numeric', 'between:20,300'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'paymentMethod' => ['required', Rule::in(array_keys(config('benya.payment_methods')))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'serviceId.required' => 'Elige el tratamiento realizado.',
            'waist.numeric' => 'La cintura debe ser un número.',
            'abdomen.numeric' => 'El abdomen debe ser un número.',
            'weight.numeric' => 'El peso debe ser un número.',
            'amount.numeric' => 'El monto debe ser un número.',
            'amount.min' => 'El monto no puede ser negativo.',
            'paymentMethod.in' => 'Elige un medio de pago válido.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['serviceId' => 'tratamiento', 'waist' => 'cintura', 'abdomen' => 'abdomen', 'weight' => 'peso', 'amount' => 'monto cobrado', 'paymentMethod' => 'medio de pago'];
    }
}
