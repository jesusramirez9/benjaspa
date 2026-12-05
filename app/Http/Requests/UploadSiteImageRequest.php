<?php

namespace App\Http\Requests;

class UploadSiteImageRequest extends BenyaFormRequest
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
            'uploads.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'uploads.*.image' => 'El archivo debe ser una imagen.',
            'uploads.*.mimes' => 'Usa una imagen JPG, PNG o WEBP.',
            'uploads.*.max' => 'La imagen no debe pesar más de 10 MB.',
        ];
    }
}
