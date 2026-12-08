@php
    // Sin dependencias críticas: si la base de datos falla, se usa el WhatsApp por defecto.
    $wa = rescue(fn () => \App\Support\SiteSettings::whatsapp(), config('benya.default_settings.whatsapp_primary'), false);
@endphp
<!DOCTYPE html>
<html lang="es-PE">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — Benja Spa</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;flex-direction:column;background:#fbf4f1;color:#3e231e;font-family:Jost,system-ui,sans-serif;-webkit-font-smoothing:antialiased}
        a{color:inherit;text-decoration:none}
        header{padding:18px 24px;max-width:1200px;width:100%;margin:0 auto}
        .logo{display:inline-flex;flex-direction:column;line-height:1}
        .logo b{font-weight:400;font-size:20px;letter-spacing:.28em}
        .logo small{margin-top:5px;font-size:10px;letter-spacing:.22em;text-transform:uppercase;color:#a24f59}
        main{flex:1;display:flex;align-items:center;justify-content:center;padding:40px 24px 80px}
        .card{max-width:560px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:18px}
        .code{font-family:'Cormorant Garamond',Georgia,serif;font-style:italic;font-size:clamp(96px,20vw,150px);line-height:.9;color:#a24f59;opacity:.9}
        .eyebrow{font-size:12px;font-weight:500;letter-spacing:.3em;text-transform:uppercase;color:#a07a3c}
        h1{margin:0;font-family:'Cormorant Garamond',Georgia,serif;font-weight:500;font-size:clamp(34px,5vw,46px);line-height:1.05}
        p{margin:0;font-size:16px;font-weight:300;line-height:1.65;color:#6d5550}
        .actions{display:flex;flex-wrap:wrap;justify-content:center;gap:12px;margin-top:10px}
        .btn{display:inline-flex;align-items:center;border-radius:999px;padding:14px 26px;font-size:15px;font-weight:500;transition:background .2s}
        .btn-primary{background:#a24f59;color:#fff}.btn-primary:hover{background:#7d3741}
        .btn-wa{background:#25a35a;color:#fff}.btn-wa:hover{background:#1d8549}
        .btn-outline{border:1px solid #a24f59;color:#a24f59}.btn-outline:hover{background:#f3e1dc}
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo"><b>BENJA SPA</b><small>Estética, belleza y salud</small></a>
    </header>
    <main>
        <div class="card">
            <span class="code">@yield('code')</span>
            <span class="eyebrow">@yield('eyebrow', 'Ups')</span>
            <h1>@yield('heading')</h1>
            <p>@yield('message')</p>
            <div class="actions">
                @hasSection('actions')
                    @yield('actions')
                @else
                    <a href="/" class="btn btn-primary">Volver al inicio</a>
                    @if ($wa)
                        <a href="https://wa.me/51{{ $wa }}" target="_blank" rel="noopener" class="btn btn-wa">Escríbenos por WhatsApp</a>
                    @endif
                @endif
            </div>
        </div>
    </main>
</body>
</html>
