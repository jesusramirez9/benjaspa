<!DOCTYPE html>
<html lang="es-PE">
<head>
    @include('partials.head', ['title' => ($title ?? 'Mi cuenta').' — Benja Spa', 'noindex' => true])
</head>
<body class="min-h-screen bg-benya-cream font-sans text-benya-ink antialiased">
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-2">
        <div class="flex flex-col justify-between gap-10 bg-benya-cocoa px-8 py-12 text-[#f6e9e4] sm:px-16 sm:py-14">
            <x-benya.logo dark :href="route('home')" />

            <div class="flex max-w-[460px] flex-col gap-[22px]">
                <h1 class="m-0 font-display text-[44px] font-medium leading-[1.02] text-white sm:text-[56px]">Tu espacio en <em class="text-benya-gold-light">Club Benja</em></h1>
                <p class="m-0 text-[16px] font-light leading-[1.65] text-benya-on-dark">Revisa tus sellos, tus próximas sesiones, tus recibos y cómo avanzan tus medidas.</p>
                <div class="grid grid-cols-[repeat(5,40px)] gap-2.5 pt-2" aria-hidden="true">
                    <div class="size-10 rounded-full border border-benya-gold-light bg-benya-gold-light/20"></div>
                    <div class="size-10 rounded-full border border-benya-gold-light bg-benya-gold-light/20"></div>
                    <div class="size-10 rounded-full border border-benya-gold-light bg-benya-gold-light/20"></div>
                    <div class="size-10 rounded-full border border-white/25"></div>
                    <div class="size-10 rounded-full bg-benya-gold-light"></div>
                </div>
            </div>

            <span class="text-[13px] text-benya-soft">#BenjaSpaPiensaEnTi</span>
        </div>

        <div class="flex items-center justify-center px-8 py-14">
            <div class="flex w-full max-w-[420px] flex-col gap-[22px]">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
