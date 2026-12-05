<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Config;

class UpdatePricesRequest extends BenyaFormRequest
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
        return collect(Config::array('benya.default_prices'))
            ->mapWithKeys(fn ($v, $key) => ["prices.$key" => ['required', 'numeric', 'min:0', 'max:99999']])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'prices.*.required' => 'Revisa los precios: ninguno puede quedar vacío.',
            'prices.*.numeric' => 'Revisa los precios: deben ser números válidos.',
            'prices.*.min' => 'Revisa los precios: no pueden ser negativos.',
            'prices.*.max' => 'Revisa los precios: el valor es demasiado alto.',
        ];
    }
}
