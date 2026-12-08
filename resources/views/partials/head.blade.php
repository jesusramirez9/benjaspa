@php
    $pageTitle = $title ?? 'Benja Spa — Estética, Belleza y Salud';
    $pageDescription = $description ?? rescue(fn () => \App\Support\Seo::defaultDescription(), 'Benja Spa: estética, belleza y salud.', false);
    // JPG 1200×630: WhatsApp y Facebook no siempre muestran WebP en la vista previa.
    $pageImage = $ogImage ?? asset('img/og-cover.jpg');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
@if ($noindex ?? false)
    <meta name="robots" content="noindex, nofollow">
@else
    <link rel="canonical" href="{{ url()->current() }}">
@endif
<meta name="theme-color" content="#fbf4f1">

{{-- Vista previa al compartir (WhatsApp, Facebook, Instagram, X) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="Benja Spa">
<meta property="og:locale" content="es_PE">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $pageImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Benja Spa">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $pageImage }}">

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
@isset($jsonLd)
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endisset
@vite(['resources/css/app.css', 'resources/js/app.js'])
