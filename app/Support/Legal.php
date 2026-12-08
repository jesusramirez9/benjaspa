<?php

namespace App\Support;

/**
 * Datos del proveedor para documentos legales (Libro de Reclamaciones y Política de privacidad).
 */
class Legal
{
    /**
     * @return array{name: string, ruc: string|null, address: string|null, email: string|null}
     */
    public static function provider(): array
    {
        $address = trim(SiteSettings::get('address', '').' '.SiteSettings::get('address_reference', ''));

        return [
            'name' => SiteSettings::businessName(),
            'ruc' => SiteSettings::get('ruc'),
            'address' => $address !== '' ? $address : null,
            'email' => SiteSettings::get('legal_email'),
        ];
    }
}
