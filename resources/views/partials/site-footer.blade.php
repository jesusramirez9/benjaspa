@php
    $socials = \App\Support\SiteSettings::socials();
    $legal = \App\Support\Legal::provider();
    $icons = [
        'Instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
        'Facebook' => '<path d="M15.5 3h-2.5A3.5 3.5 0 0 0 9.5 6.5V9.5h-2.5V13h2.5v8H13v-8h2.6l.5-3.5H13V7a1 1 0 0 1 1-1h1.5V3Z"/>',
        'TikTok' => '<path d="M15 3c.4 2.6 2 4.3 5 4.6v3.6c-1.9 0-3.6-.6-5-1.6V15a6 6 0 1 1-6-6v3.7a2.3 2.3 0 1 0 2.3 2.3V3H15Z"/>',
    ];
    $home = request()->routeIs('home') ? '' : route('home');
@endphp
<footer class="mx-auto flex max-w-[1200px] flex-col gap-8 px-6 pt-14 pb-10 text-[13px] text-benya-muted-3">
    <div class="flex flex-wrap items-start justify-between gap-8">
        <div class="flex flex-col gap-1">
            <span class="text-[16px] tracking-[0.28em] text-benya-ink">BENJA SPA</span>
            <span>Estética, belleza y salud</span>
            @if ($socials)
                <div class="mt-3 flex gap-2.5">
                    @foreach ($socials as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener me" aria-label="{{ $network }} de Benja Spa" class="flex size-10 items-center justify-center rounded-full border border-benya-line bg-white text-benya-cocoa transition-colors hover:border-benya-rose hover:text-benya-rose">
                            <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$network] !!}</svg>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <nav class="flex flex-col gap-2" aria-label="Enlaces legales">
            <a href="{{ $home }}#reserva" class="text-benya-muted-3 hover:text-benya-rose">Agenda tu cita</a>
            <a href="{{ route('privacy') }}" class="text-benya-muted-3 hover:text-benya-rose">Política de privacidad</a>
            <a href="{{ route('login') }}" class="text-benya-muted-3 hover:text-benya-rose">Mi cuenta</a>
        </nav>

        <x-benya.complaint-book-badge />
    </div>

    <div class="flex flex-wrap justify-between gap-3 border-t border-benya-line-2 pt-6">
        <span>© {{ now()->year }} {{ $legal['name'] }}@if ($legal['ruc']) · RUC {{ $legal['ruc'] }}@endif</span>
        <span>#BenjaSpaPiensaEnTi</span>
    </div>
</footer>
