<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Models\Service;
use Illuminate\Validation\Rule;

class SellPackageRequest extends BenyaFormRequest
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
            'packageId' => ['required', 'integer', Rule::exists(Service::class, 'id')->where('is_package', true)],
            'paymentMethod' => ['required', Rule::in([PaymentMethod::Yape->value, PaymentMethod::Plin->value, PaymentMethod::Cash->value, PaymentMethod::Card->value])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'packageId.required' => 'Elige un paquete.',
            'packageId.exists' => 'Elige un paquete válido.',
            'paymentMethod.in' => 'Elige un medio de pago válido.',
        ];
    }
}
