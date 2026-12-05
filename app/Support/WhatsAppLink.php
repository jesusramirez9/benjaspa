<?php

namespace App\Support;

class WhatsAppLink
{
    /**
     * Enlace wa.me a un número (se antepone 51 a los celulares de 9 dígitos).
     */
    public static function to(?string $phone, string $text = ''): string
    {
        $number = Phone::normalize($phone) ?? '';

        return 'https://wa.me/'.$number.($text !== '' ? '?text='.rawurlencode($text) : '');
    }

    /**
     * Enlace al WhatsApp principal del spa.
     */
    public static function spa(string $text = ''): string
    {
        return self::to(SiteSettings::whatsapp(), $text);
    }

    /**
     * Enlace para compartir un texto sin destinatario.
     */
    public static function share(string $text): string
    {
        return 'https://wa.me/?text='.rawurlencode($text);
    }
}
