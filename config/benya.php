<?php

return [

    /*
    | Serie de los recibos (correlativo B001-0000).
    */
    'receipt_series' => env('BENYA_RECEIPT_SERIES', 'B001'),

    /*
    | Sellos necesarios para que la siguiente sesión sea de regalo.
    */
    'stamps_for_gift' => 9,

    /*
    | Cupón de bienvenida.
    */
    'welcome_coupon' => [
        'code' => 'BENJA10',
        'description' => '10% en tu primera cita',
        'value' => 10,
    ],

    /*
    | Horas disponibles para reservar.
    */
    'times' => ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00'],

    /*
    | Medios de pago (valor => etiqueta).
    */
    'payment_methods' => [
        'package' => 'Incluido en paquete',
        'yape' => 'Yape',
        'plin' => 'Plin',
        'cash' => 'Efectivo',
        'card' => 'Tarjeta',
    ],

    /*
    | Precios originales (botón "Restaurar precios originales").
    */
    'default_prices' => [
        'carboxi' => 299.90,
        'lipo' => 299.00,
        'pack1' => 200.00,
        'pack2' => 300.00,
        'pack3' => 380.00,
        'pack4' => 450.00,
        'facial' => 129.00,
        'facial_regular' => 150.00,
        'makeup1' => 200.00,
        'makeup2' => 280.00,
    ],

    /*
    | Imágenes administrables de la landing y su archivo original en public/img.
    */
    'images' => [
        'hero' => ['label' => 'Portada (hero)', 'default' => 'img/lipo.webp'],
        'carboxi' => ['label' => 'Carboxiterapia', 'default' => 'img/carboxi.webp'],
        'lipo' => ['label' => 'Liporeductor Intensivo', 'default' => 'img/lipo.webp'],
        'pack1' => ['label' => 'Pack Reductor 01', 'default' => 'img/pack1.webp'],
        'pack2' => ['label' => 'Pack Reductor 02', 'default' => 'img/pack2.webp'],
        'pack3' => ['label' => 'Pack Reductor 03', 'default' => 'img/pack3.webp'],
        'pack4' => ['label' => 'Pack Reductor 04', 'default' => 'img/pack4.webp'],
        'facial' => ['label' => 'Facial Glow', 'default' => 'img/facial.webp'],
        'makeup' => ['label' => 'Studio Makeup', 'default' => 'img/makeup.webp'],
    ],

    'image_max_size' => 1600,

    /*
    | Plazo legal de respuesta del Libro de Reclamaciones (días hábiles).
    */
    'complaint_response_days' => 15,

    /*
    | Ajustes de contacto por defecto.
    */
    'default_settings' => [
        'whatsapp_primary' => '949836018',
        'whatsapp_secondary' => '938803801',
        'phone' => '3139738',
        'address' => '',
        'address_reference' => '',
        'hours_weekdays' => '',
        'hours_saturday' => '',
        'hours_sunday' => '',
        'show_christmas_promo' => '1',
        'show_makeup' => '1',
        'show_welcome_popup' => '1',
        // Datos legales: Libro de Reclamaciones y Política de privacidad.
        'business_name' => '',
        'ruc' => '',
        'legal_email' => '',
        // Redes sociales (URL completa; si están vacías no se muestran).
        'facebook_url' => '',
        'instagram_url' => '',
        'tiktok_url' => '',
    ],

    /*
    | Canal de WhatsApp para recordatorios: "link" (sin API, registra el enlace wa.me)
    | o "meta" (WhatsApp Cloud API).
    */
    'whatsapp' => [
        'driver' => env('WHATSAPP_DRIVER', 'link'),
        'meta' => [
            'token' => env('WHATSAPP_META_TOKEN'),
            'phone_number_id' => env('WHATSAPP_META_PHONE_NUMBER_ID'),
            'version' => env('WHATSAPP_META_VERSION', 'v21.0'),
        ],
    ],

];
