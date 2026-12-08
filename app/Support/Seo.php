<?php

namespace App\Support;

/**
 * Metadatos para buscadores y redes sociales.
 */
class Seo
{
    public static function defaultDescription(): string
    {
        $from = SiteSettings::packsFrom();

        return 'Benja Spa: tratamientos reductores, carboxiterapia, liporeductor, faciales y maquillaje profesional.'
            .($from > 0 ? ' Packs desde S/ '.number_format($from, 0).'.' : '')
            .' Agenda tu cita por WhatsApp.';
    }

    /**
     * Datos estructurados schema.org (DaySpa) para Google y la búsqueda local.
     *
     * @return array<string, mixed>
     */
    public static function localBusiness(): array
    {
        $address = SiteSettings::get('address');
        $prices = collect(SiteSettings::services())->where('is_active', true)->pluck('price')->filter();
        $phone = SiteSettings::whatsapp();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'DaySpa',
            'name' => 'Benja Spa',
            'legalName' => SiteSettings::get('business_name'),
            'taxID' => SiteSettings::get('ruc'),
            'description' => self::defaultDescription(),
            'url' => route('home'),
            'image' => asset('img/og-cover.jpg'),
            'telephone' => $phone !== '' ? '+51'.$phone : null,
            'priceRange' => $prices->isNotEmpty() ? 'S/ '.number_format((float) $prices->min(), 0).' – S/ '.number_format((float) $prices->max(), 0) : null,
            'currenciesAccepted' => 'PEN',
            'paymentAccepted' => 'Efectivo, Yape, Plin, Tarjeta',
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressCountry' => 'PE',
            ] : null,
            'hasMap' => $address ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address) : null,
            'sameAs' => array_values(SiteSettings::socials()) ?: null,
        ]);
    }
}
