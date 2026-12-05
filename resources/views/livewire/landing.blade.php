@use('App\Support\Fmt')
@use('App\Support\Phone')
@use('App\Support\WhatsAppLink')
@use('Illuminate\Support\Facades\Storage')
@php
    $wa1 = $settings['whatsapp_primary'] ?? '';
    $wa2 = $settings['whatsapp_secondary'] ?? '';
    $phone = $settings['phone'] ?? '';
    $wa1Link = WhatsAppLink::to($wa1);
    $packs = collect($svc)->where('category', 'pack')->where('is_active', true)->values();
    $h2 = 'm-0 font-display font-medium text-section text-benya-cocoa';
@endphp

<div class="min-h-screen bg-benya-cream">

    {{-- 1. Header sticky --}}
    @php
        $navLinks = array_filter([
            '#packs' => 'Packs reductores',
            '#test' => '¿Cuál es para mí?',
            '#facial' => $showChristmas ? 'Facial' : null,
            '#makeup' => $showMakeup ? 'Maquillaje' : null,
            '#club' => 'Club Benya',
        ]);
        $accountUrl = auth()->check() ? auth()->user()->homePath() : route('login');
    @endphp
    <header
        x-data="{ open: false }"
        x-on:keydown.escape.window="open = false"
        x-on:resize.window="if (window.innerWidth >= 1024) open = false"
        x-effect="document.documentElement.classList.toggle('overflow-hidden', open)"
        class="sticky top-0 z-30 border-b border-benya-line-2 bg-benya-cream/90 backdrop-blur-[10px]"
    >
        <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-5 py-3 lg:gap-5 lg:px-6 lg:py-3.5">
            <x-benya.logo href="#inicio" />

            {{-- Escritorio --}}
            <nav class="hidden items-center gap-[22px] text-[14px] tracking-[0.02em] lg:flex" aria-label="Principal">
                @foreach ($navLinks as $href => $label)
                    <a href="{{ $href }}" class="text-benya-ink transition-colors hover:text-benya-rose">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="hidden items-center gap-5 lg:flex">
                <a href="{{ $accountUrl }}" class="whitespace-nowrap text-[14px] font-medium text-benya-rose">Mi cuenta</a>
                <a href="#reserva" class="whitespace-nowrap rounded-full bg-benya-rose px-[22px] py-[11px] text-[14px] font-medium tracking-[0.03em] text-white hover:bg-benya-rose-dark hover:text-white">Agenda tu cita</a>
            </div>

            {{-- Móvil: CTA compacto + botón de menú --}}
            <div class="flex items-center gap-2 lg:hidden">
                <a href="#reserva" x-on:click="open = false" class="hidden whitespace-nowrap rounded-full bg-benya-rose px-4 py-2.5 min-[400px]:inline-block text-[13px] font-medium tracking-[0.03em] text-white hover:bg-benya-rose-dark hover:text-white">Agenda tu cita</a>
                <button
                    type="button"
                    x-on:click="open = !open"
                    x-bind:aria-expanded="open"
                    aria-controls="menu-movil"
                    class="relative flex size-11 cursor-pointer items-center justify-center rounded-full border border-benya-line bg-white text-benya-cocoa"
                >
                    <span class="sr-only" x-text="open ? 'Cerrar menú' : 'Abrir menú'">Abrir menú</span>
                    <span aria-hidden="true" class="absolute h-[1.5px] w-[18px] rounded bg-current transition-transform duration-300" x-bind:class="open ? 'rotate-45' : '-translate-y-[6px]'"></span>
                    <span aria-hidden="true" class="absolute h-[1.5px] w-[18px] rounded bg-current transition-opacity duration-200" x-bind:class="open && 'opacity-0'"></span>
                    <span aria-hidden="true" class="absolute h-[1.5px] w-[18px] rounded bg-current transition-transform duration-300" x-bind:class="open ? '-rotate-45' : 'translate-y-[6px]'"></span>
                </button>
            </div>
        </div>

        {{-- Panel móvil --}}
        <div
            id="menu-movil"
            x-cloak
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="absolute inset-x-0 top-full h-[calc(100dvh-100%)] overflow-y-auto border-t border-benya-line-2 bg-benya-cream lg:hidden"
        >
            <nav class="mx-auto flex max-w-[560px] flex-col px-5 pt-2 pb-8" aria-label="Menú móvil">
                @foreach ($navLinks as $href => $label)
                    <a href="{{ $href }}" x-on:click="open = false" class="group flex items-center justify-between border-b border-benya-line-2 py-[18px] font-display text-[26px] leading-none text-benya-cocoa">
                        {{ $label }}
                        <svg class="size-5 text-benya-rose transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 4l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                @endforeach

                <div class="mt-7 flex flex-col gap-3">
                    <a href="#reserva" x-on:click="open = false" class="rounded-full bg-benya-rose px-6 py-4 text-center text-[15px] font-medium tracking-[0.03em] text-white hover:bg-benya-rose-dark hover:text-white">Agenda tu cita</a>
                    <a href="{{ $accountUrl }}" class="rounded-full border border-benya-rose px-6 py-[15px] text-center text-[15px] font-medium text-benya-rose">{{ auth()->check() ? 'Mi cuenta' : 'Ingresar a mi cuenta' }}</a>
                    @if ($wa1Link)
                        <a href="{{ $wa1Link }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 px-6 py-3 text-[14px] text-benya-muted">
                            <span class="size-2 rounded-full bg-benya-whatsapp"></span>
                            Escríbenos al WhatsApp{{ $wa1 ? ' · '.Phone::format($wa1) : '' }}
                        </a>
                    @endif
                </div>
            </nav>
        </div>
    </header>

    {{-- 2. Hero --}}
    <section id="inicio" class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,440px),1fr))] items-center gap-14 px-6 pt-[72px] pb-14">
        <div class="flex flex-col gap-[26px]">
            <x-benya.eyebrow>Centro de estética corporal y facial</x-benya.eyebrow>
            <h1 class="m-0 font-display text-hero font-medium text-balance text-benya-cocoa">Moldea tu cuerpo y <em class="text-benya-rose">siéntete increíble</em></h1>
            <p class="m-0 max-w-[480px] text-[18px] font-light leading-[1.65] text-pretty text-benya-muted">Tratamientos reductores con tecnología, faciales profundos y maquillaje profesional en un solo lugar. Resultados visibles, atención personalizada.</p>
            <div class="flex flex-wrap gap-3.5">
                <x-benya.button href="#packs" size="lg">Ver tratamientos</x-benya.button>
                <x-benya.button :href="$wa1Link" variant="secondary" size="lg" target="_blank" rel="noopener">Escríbenos al WhatsApp</x-benya.button>
            </div>
            <div class="flex flex-wrap gap-9 border-t border-benya-line-2 pt-[18px]">
                <div class="flex flex-col gap-1">
                    <span class="font-display text-[34px] leading-none text-benya-rose">{{ Fmt::money($packsFrom) }}</span>
                    <span class="text-[13px] text-benya-muted-2">Packs reductores desde</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-display text-[34px] leading-none text-benya-rose">50 min</span>
                    <span class="text-[13px] text-benya-muted-2">Por sesión liporeductora</span>
                </div>
            </div>
        </div>
        <div class="relative">
            <div class="arch-top aspect-[4/5] overflow-hidden bg-benya-blush-3 shadow-hero">
                <img src="{{ $images['hero'] }}" alt="Tratamiento liporeductor" class="block size-full object-cover object-[35%_50%]">
            </div>
            <div class="absolute bottom-9 -left-3.5 flex flex-col gap-0.5 rounded-[18px] bg-white px-5 py-4 shadow-float">
                <span class="text-[11px] uppercase tracking-[0.2em] text-benya-gold">Tecnología</span>
                <span class="font-display text-[22px] text-benya-cocoa">que moldea tu silueta</span>
            </div>
        </div>
    </section>

    {{-- 3. Banda de beneficios --}}
    <section class="bg-benya-blush">
        <div class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-5 px-6 py-[30px] text-center">
            @foreach ([['Reduce medidas', 'Grasa localizada'], ['Mejora la firmeza', 'Y la textura de la piel'], ['Activa la circulación', 'Atenúa la celulitis'], ['Bienestar', 'Y relajación']] as [$t, $s])
                <div class="flex flex-col gap-1">
                    <span class="font-display text-[24px] text-benya-cocoa">{{ $t }}</span>
                    <span class="text-[13px] text-benya-muted-2">{{ $s }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. Tratamientos corporales --}}
    <section id="corporal" class="mx-auto max-w-[1200px] px-6 pt-24 pb-10">
        <div class="mb-12 flex max-w-[640px] flex-col gap-3">
            <x-benya.eyebrow>Tratamientos corporales</x-benya.eyebrow>
            <h2 class="{{ $h2 }}">Programas de 10 sesiones</h2>
        </div>

        <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,480px),1fr))] gap-7">
            @if ($carboxi = $svc['carboxi'] ?? null)
                <article class="grid grid-cols-1 overflow-hidden rounded-[28px] border border-benya-line bg-white sm:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
                    <div class="min-h-[220px] bg-benya-blush-3"><img src="{{ $images['carboxi'] }}" alt="Carboxiterapia corporal" class="block size-full object-cover"></div>
                    <div class="flex flex-col gap-[18px] px-7 py-8">
                        <div class="flex flex-col gap-0.5">
                            <h3 class="m-0 font-display text-[34px] font-semibold leading-[1.05] text-benya-cocoa">{{ $carboxi['title'] }}</h3>
                            <span class="font-display text-[22px] italic text-benya-rose">{{ $carboxi['subtitle'] }}</span>
                        </div>
                        <div class="flex flex-col gap-2">
                            <span class="text-[12px] font-medium uppercase tracking-[0.18em] text-benya-gold">Incluye zonas</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($carboxi['zones'] as $zone)
                                    <span class="rounded-full bg-benya-blush-2 px-3 py-1.5 text-[13px] text-benya-chip">{{ $zone }}</span>
                                @endforeach
                            </div>
                        </div>
                        <p class="m-0 text-[14px] leading-[1.6] text-benya-muted">{{ $carboxi['description'] }}</p>
                        <div class="mt-auto flex items-end justify-between gap-3 border-t border-benya-line pt-[18px]">
                            <div class="flex flex-col">
                                <span class="text-[13px] text-benya-muted-2">{{ $carboxi['sessions'] }} sesiones</span>
                                <x-benya.price :amount="$carboxi['price']" />
                            </div>
                            <a href="{{ WhatsAppLink::to($wa1, 'Hola, quiero información sobre Carboxiterapia corporal') }}" target="_blank" rel="noopener" class="border-b border-benya-rose pb-0.5 text-[14px] font-medium text-benya-rose">Reservar</a>
                        </div>
                    </div>
                </article>
            @endif

            @if ($lipo = $svc['lipo'] ?? null)
                <article class="flex flex-col overflow-hidden rounded-[28px] bg-benya-cocoa text-[#f6e9e4]">
                    <div class="aspect-[16/7] bg-[#5a3630]"><img src="{{ $images['lipo'] }}" alt="Liporeductor intensivo" class="block size-full object-cover"></div>
                    <div class="flex flex-1 flex-col gap-[18px] px-[30px] pt-[30px] pb-8">
                        <div class="flex flex-wrap items-start justify-between gap-3.5">
                            <h3 class="m-0 font-display text-[34px] font-semibold leading-[1.05] text-white">{{ $lipo['name'] }}</h3>
                            <span class="rounded-full border border-[#c9a46a] px-3 py-1.5 text-[12px] tracking-[0.05em] text-benya-gold-light">{{ $lipo['subtitle'] }}</span>
                        </div>
                        <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-x-5 gap-y-2 text-[14px] text-benya-on-dark">
                            @foreach ($lipo['includes'] as $item)
                                <span>{{ $item }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto flex items-end justify-between gap-3 border-t border-white/15 pt-[18px]">
                            <div class="flex flex-col">
                                <span class="text-[13px] text-benya-soft">{{ $lipo['sessions'] }} sesiones</span>
                                <x-benya.price :amount="$lipo['price']" tone="gold" />
                            </div>
                            <x-benya.button :href="WhatsAppLink::to($wa1, 'Hola, quiero información sobre el Liporeductor Intensivo')" variant="gold" target="_blank" rel="noopener" class="!px-[22px] !py-3">Reservar</x-benya.button>
                        </div>
                    </div>
                </article>
            @endif
        </div>
    </section>

    {{-- 5. Packs reductores --}}
    <section id="packs" class="mx-auto max-w-[1200px] px-6 pt-20 pb-10">
        <div class="mb-11 flex flex-wrap items-end justify-between gap-6">
            <div class="flex max-w-[620px] flex-col gap-3">
                <x-benya.eyebrow>Packs reductores</x-benya.eyebrow>
                <h2 class="{{ $h2 }}">Elige la zona que quieres <em class="text-benya-rose">moldear</em></h2>
            </div>
            <p class="m-0 max-w-[360px] text-[15px] leading-[1.6] text-benya-muted">Lipoláser, ultracavitación y vacunterapia combinados según cada zona.</p>
        </div>

        <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,250px),1fr))] gap-[22px]">
            @foreach ($packs as $i => $pack)
                <article class="flex flex-col overflow-hidden rounded-[24px] border border-benya-line bg-white transition-shadow hover:shadow-pack">
                    <div class="relative aspect-[3/2] bg-benya-blush-3">
                        <img src="{{ $images[$pack['key']] ?? $images['hero'] }}" alt="{{ $pack['title'] }}" class="block size-full object-cover">
                        <span class="absolute top-3.5 left-3.5 flex size-[42px] items-center justify-center rounded-full bg-benya-rose font-display text-[20px] font-semibold text-white">{{ sprintf('%02d', $i + 1) }}</span>
                    </div>
                    <div class="flex flex-1 flex-col gap-3.5 px-[22px] pt-[22px] pb-6">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-display text-[18px] italic text-benya-rose">Pack Reductor</span>
                            <h3 class="m-0 text-[18px] font-medium leading-[1.3] text-benya-cocoa">{{ $pack['title'] }}</h3>
                        </div>
                        <div class="flex flex-col gap-1.5 text-[14px] text-benya-muted">
                            <span>Zonas: {{ implode(', ', $pack['zones']) }}</span>
                            <span>Con {{ $pack['technology'] }}</span>
                        </div>
                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-benya-line pt-3.5">
                            <span class="rounded-full bg-benya-blush-2 px-3 py-1.5 text-[13px] whitespace-nowrap text-benya-chip">{{ $pack['sessions'] }} sesiones</span>
                            <x-benya.price :amount="$pack['price']" size="text-[30px]" />
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 6. Test de recomendación --}}
    <livewire:landing.treatment-quiz />

    {{-- 7. Antes y después --}}
    @if ($beforeAfters->isNotEmpty())
        <section id="resultados" class="mx-auto max-w-[1200px] px-6 pt-20 pb-10">
            <div class="mb-10 flex max-w-[640px] flex-col gap-3">
                <x-benya.eyebrow>Resultados reales</x-benya.eyebrow>
                <h2 class="{{ $h2 }}">Antes y después</h2>
            </div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-6">
                @foreach ($beforeAfters as $ba)
                    <div class="flex flex-col gap-3">
                        <div class="grid aspect-[4/3] min-w-0 grid-cols-2 gap-1.5">
                            @foreach (['before_path' => 'Foto ANTES', 'after_path' => 'Foto DESPUÉS'] as $field => $placeholder)
                                @if ($ba->{$field})
                                    <img src="{{ Storage::disk('public')->url($ba->{$field}) }}" alt="{{ $placeholder }} · {{ $ba->title }}" class="size-full min-w-0 rounded-[18px] object-cover">
                                @else
                                    <div class="placeholder-stripes flex size-full min-w-0 items-center justify-center rounded-[18px]">
                                        <span class="rounded-lg bg-benya-cream px-2.5 py-1.5 font-mono text-[12px] text-benya-muted-3">{{ $placeholder }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <span class="text-[14px] text-benya-muted"><strong class="font-medium text-benya-cocoa">{{ $ba->title }}</strong>@if ($ba->detail) · {{ $ba->detail }}@endif</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 8. Facial Glow Navideño --}}
    @if ($showChristmas && ($facial = $svc['facial'] ?? null))
        <section id="facial" class="px-6 pt-20 pb-10">
            <div class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,420px),1fr))] overflow-hidden rounded-[36px] bg-gradient-to-br from-[#f6e4dc] to-[#f1d6cf]">
                <div class="flex flex-col gap-[22px] px-8 py-14 sm:px-12">
                    <span class="self-start rounded-full bg-benya-rose px-4 py-[7px] text-[12px] uppercase tracking-[0.2em] text-white">Especial Navidad</span>
                    <h2 class="m-0 font-display text-[clamp(40px,5vw,60px)] font-medium leading-none text-benya-cocoa">Facial <em class="font-semibold text-benya-gold">Glow</em> Navideño</h2>
                    <p class="m-0 max-w-[460px] text-[17px] font-light leading-[1.6] text-benya-muted">{{ $facial['description'] }}</p>
                    <div class="grid grid-cols-2 gap-x-5 gap-y-[7px] text-[14px] text-benya-body">
                        @foreach ($facial['includes'] as $item)
                            <span>{{ $item }}</span>
                        @endforeach
                    </div>
                    <span class="text-[12px] text-benya-muted-3">*Según evaluación</span>
                    <div class="flex flex-wrap items-center gap-6 pt-2">
                        <div class="flex items-baseline gap-3">
                            <x-benya.price :amount="$facial['price']" size="text-[56px]" />
                            @if ($facial['regular_price'])
                                <span class="text-[15px] text-benya-muted-3 line-through">{{ Fmt::money($facial['regular_price']) }}</span>
                            @endif
                        </div>
                        <x-benya.button :href="WhatsAppLink::to($wa1, 'Hola, quiero agendar el Facial Glow Navideño')" target="_blank" rel="noopener" class="!px-[26px] !py-3.5 !text-[15px]">Agenda con anticipación</x-benya.button>
                    </div>
                </div>
                <div class="min-h-[420px] bg-[#ead0c8]"><img src="{{ $images['facial'] }}" alt="Facial Glow" class="block size-full object-cover object-[center_30%]"></div>
            </div>
        </section>
    @endif

    {{-- 9. Studio Makeup --}}
    @if ($showMakeup)
        <section id="makeup" class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,400px),1fr))] items-center gap-14 px-6 pt-20 pb-10">
            <div class="arch-bottom aspect-[4/5] w-full max-w-[480px] justify-self-center overflow-hidden bg-benya-blush-3">
                <img src="{{ $images['makeup'] }}" alt="Maquillaje de promoción" class="block size-full object-cover object-[center_20%]">
            </div>
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-3">
                    <x-benya.eyebrow>Studio Makeup · Teresa Balvin</x-benya.eyebrow>
                    <h2 class="{{ $h2 }}">Pack Promoción: <em class="text-benya-rose">brilla en tu noche</em></h2>
                </div>
                @foreach (['makeup1' => 'Opción 1', 'makeup2' => 'Opción 2'] as $key => $option)
                    @if ($m = $svc[$key] ?? null)
                        <div class="flex flex-wrap justify-between gap-5 rounded-[22px] border border-benya-line bg-white px-[26px] py-6">
                            <div class="flex flex-col gap-2.5">
                                <span class="text-[12px] font-medium uppercase tracking-[0.18em] text-benya-gold">{{ $option }}</span>
                                <h3 class="m-0 text-[20px] font-medium text-benya-cocoa">{{ $m['name'] }}</h3>
                                <span class="text-[14px] leading-[1.6] text-benya-muted">{{ $m['description'] }}</span>
                            </div>
                            <x-benya.price :amount="$m['price']" size="text-[42px]" class="self-center" />
                        </div>
                    @endif
                @endforeach
                <x-benya.button :href="WhatsAppLink::to($wa1, 'Hola, quiero reservar el Pack Promoción de maquillaje')" variant="secondary" target="_blank" rel="noopener" class="self-start !px-[26px] !py-3.5 !text-[15px]">Reservar mi maquillaje</x-benya.button>
            </div>
        </section>
    @endif

    {{-- 10. Club Benya + Gift card --}}
    <section id="club" class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,460px),1fr))] gap-7 px-6 pt-20 pb-10">
        <div class="flex flex-col gap-[22px] rounded-[32px] bg-benya-cocoa px-8 py-12 text-[#f6e9e4] sm:px-11">
            <x-benya.eyebrow tone="light">Club Benya</x-benya.eyebrow>
            <h2 class="m-0 font-display text-[clamp(36px,4vw,48px)] font-medium leading-[1.05] text-white">Mientras más vuelves, <em class="text-benya-gold-light">más ganas</em></h2>
            <p class="m-0 text-[15px] leading-[1.6] text-benya-on-dark">Cada sesión suma un sello en tu tarjeta. Al completar 9, tu 10.ª sesión es de regalo.</p>
            <x-benya.stamp-card :stamps="3" class="max-w-[400px]" />
            <div class="flex flex-col gap-2.5 border-t border-white/15 pt-4 text-[14px] text-benya-on-dark">
                <span><strong class="font-medium text-white">Renueva tu paquete</strong> antes de 30 días y recibe un descuento especial.</span>
                <span><strong class="font-medium text-white">Refiere a una amiga</strong> y ambas reciben una sesión extra.</span>
                <span><strong class="font-medium text-white">En tu cumpleaños</strong> te espera una sorpresa.</span>
            </div>
        </div>

        @php $gifts = ['S/ 100', 'S/ 200', 'S/ 300', 'Facial Glow']; @endphp
        <div id="regalo" x-data="{ gift: 1, gifts: @js($gifts), wa: @js(WhatsAppLink::to($wa1)) }" class="flex flex-col gap-[22px] rounded-[32px] bg-benya-blush px-8 py-12 sm:px-11">
            <x-benya.eyebrow>Gift card</x-benya.eyebrow>
            <h2 class="m-0 font-display text-[clamp(36px,4vw,48px)] font-medium leading-[1.05] text-benya-cocoa">Regala un momento <em class="text-benya-rose">para ella</em></h2>
            <div class="flex aspect-[1.7] w-full max-w-[380px] flex-col justify-between rounded-[20px] bg-gradient-to-br from-benya-rose-light to-benya-rose-dark px-[26px] py-6 text-white shadow-gift">
                <div class="flex items-start justify-between">
                    <span class="text-[15px] tracking-[0.28em]">BENYA SPA</span>
                    <span class="text-[11px] uppercase tracking-[0.2em] text-benya-gold-pale">Gift card</span>
                </div>
                <span class="font-display text-[52px] font-semibold leading-none text-benya-gold-pale" x-text="gifts[gift]">{{ $gifts[1] }}</span>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <template x-for="(g, i) in gifts" :key="i">
                    <button type="button" x-on:click="gift = i" x-text="g"
                        class="cursor-pointer rounded-full border border-benya-rose px-[18px] py-2.5 text-[14px]"
                        x-bind:class="gift === i ? 'bg-benya-rose text-white' : 'bg-transparent text-benya-rose'"></button>
                </template>
            </div>
            <a x-bind:href="wa + '?text=' + encodeURIComponent('Hola Benya Spa, quiero regalar una Gift Card de ' + gifts[gift] + '.')" target="_blank" rel="noopener"
               class="self-start rounded-full bg-benya-rose px-6 py-[13px] text-[14px] font-medium text-white hover:bg-benya-rose-dark hover:text-white">Regalar por WhatsApp</a>
        </div>
    </section>

    {{-- 11. Testimonios --}}
    @if ($testimonials->isNotEmpty())
        <section id="testimonios" class="mx-auto max-w-[1200px] px-6 pt-20 pb-10">
            <div class="mb-10 flex flex-col gap-3">
                <x-benya.eyebrow>Testimonios</x-benya.eyebrow>
                <h2 class="{{ $h2 }}">Lo que dicen nuestras clientas</h2>
            </div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,300px),1fr))] gap-[22px]">
                @foreach ($testimonials as $t)
                    <figure class="m-0 flex flex-col gap-[18px] rounded-[24px] border border-benya-line bg-white p-[30px]">
                        <span class="tracking-[0.2em] text-[#c49a5c]">{{ str_repeat('★', $t->rating) }}</span>
                        <blockquote class="m-0 font-display text-[22px] italic leading-[1.35] text-benya-cocoa">“{{ $t->quote }}”</blockquote>
                        <figcaption class="mt-auto flex items-center gap-3">
                            @if ($t->photo_path)
                                <img src="{{ Storage::disk('public')->url($t->photo_path) }}" alt="{{ $t->client_name }}" class="size-11 rounded-full object-cover">
                            @else
                                <span class="placeholder-stripes size-11 shrink-0 rounded-full"></span>
                            @endif
                            <span class="flex flex-col text-[13px] text-benya-muted-2">
                                <span class="text-[15px] font-medium text-benya-cocoa">{{ $t->client_name }}</span>{{ $t->treatment }}
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 12. Reserva en línea --}}
    <section id="reserva" class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,420px),1fr))] items-start gap-12 px-6 pt-20 pb-10">
        <div class="flex flex-col gap-4">
            <x-benya.eyebrow>Reserva en línea</x-benya.eyebrow>
            <h2 class="{{ $h2 }}">Separa tu cita en <em class="text-benya-rose">1 minuto</em></h2>
            <p class="m-0 max-w-[420px] text-[15px] leading-[1.6] text-benya-muted">Elige tu tratamiento, fecha y hora. Te enviamos la solicitud por WhatsApp y te confirmamos la disponibilidad.</p>
        </div>
        <livewire:landing.booking-form />
    </section>

    {{-- 13. FAQ --}}
    <livewire:landing.faq />

    {{-- 15. Ubicación y horarios --}}
    <section id="ubicacion" class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,360px),1fr))] gap-7 px-6 pt-20">
        @if ($mapSrc)
            <div class="relative min-h-[340px] overflow-hidden rounded-[28px] bg-benya-blush-3">
                <iframe src="{{ $mapSrc }}" title="Mapa Benya Spa" loading="lazy" class="absolute inset-0 size-full border-0"></iframe>
            </div>
        @else
            <div class="placeholder-stripes flex min-h-[320px] items-center justify-center overflow-hidden rounded-[28px]">
                <span class="rounded-lg bg-benya-cream px-3 py-2 font-mono text-[13px] text-benya-muted-3">mapa — se muestra al registrar la dirección</span>
            </div>
        @endif
        <div class="flex flex-col justify-center gap-[22px]">
            <x-benya.eyebrow>Visítanos</x-benya.eyebrow>
            <h2 class="m-0 font-display text-[clamp(36px,4vw,48px)] font-medium leading-[1.05] text-benya-cocoa">Ubicación y horarios</h2>
            <div class="flex flex-col gap-1">
                <span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold">Dirección</span>
                <span class="text-[17px] text-benya-cocoa">{{ $settings['address'] ?: 'Dirección por confirmar' }}</span>
                @if ($settings['address_reference'])
                    <span class="text-[14px] text-benya-muted-2">{{ $settings['address_reference'] }}</span>
                @endif
            </div>
            <div class="grid grid-cols-[auto_1fr] gap-x-7 gap-y-2 text-[15px] text-benya-cocoa">
                <span class="text-benya-muted-2">Lunes a viernes</span><span>{{ $settings['hours_weekdays'] ?: 'Por confirmar' }}</span>
                <span class="text-benya-muted-2">Sábado</span><span>{{ $settings['hours_saturday'] ?: 'Por confirmar' }}</span>
                <span class="text-benya-muted-2">Domingo</span><span>{{ $settings['hours_sunday'] ?: 'Con cita previa' }}</span>
            </div>
        </div>
    </section>

    {{-- 14. Formulario de contacto --}}
    <section id="consulta" class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,420px),1fr))] items-start gap-12 px-6 pt-20">
        <div class="flex flex-col gap-4">
            <x-benya.eyebrow>Formulario de contacto</x-benya.eyebrow>
            <h2 class="{{ $h2 }}">¿Tienes alguna <em class="text-benya-rose">consulta</em>?</h2>
            <p class="m-0 max-w-[420px] text-[15px] leading-[1.6] text-benya-muted">Cuéntanos qué necesitas y te responderemos por WhatsApp o correo lo antes posible.</p>
        </div>
        <livewire:landing.contact-form />
    </section>

    {{-- 16. Contacto --}}
    <section id="contacto" class="px-6 pt-20">
        <div class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] items-center gap-10 rounded-[36px] bg-benya-rose px-8 py-16 text-white sm:px-12">
            <div class="flex flex-col gap-4">
                <x-benya.eyebrow tone="pale">#BenyaSpaPiensaEnTi</x-benya.eyebrow>
                <h2 class="m-0 font-display text-[clamp(38px,4.5vw,56px)] font-medium leading-[1.05] text-white">Agenda tu cita hoy</h2>
                <p class="m-0 max-w-[420px] text-[16px] font-light leading-[1.6] text-benya-on-rose">Escríbenos por WhatsApp o llámanos y te ayudamos a elegir el tratamiento ideal para ti.</p>
            </div>
            <div class="flex flex-col gap-3.5">
                @foreach (array_filter([$wa1, $wa2]) as $number)
                    <a href="{{ WhatsAppLink::to($number) }}" target="_blank" rel="noopener" class="flex items-center justify-between gap-3 rounded-[18px] bg-white px-[22px] py-[18px] text-benya-rose-dark hover:bg-[#fbeeea] hover:text-benya-rose-dark">
                        <span class="flex flex-col gap-0.5"><span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold">WhatsApp</span><span class="text-[22px] font-medium">{{ Phone::format($number) }}</span></span>
                        <span class="text-[20px]">→</span>
                    </a>
                @endforeach
                @if ($phone)
                    <a href="tel:{{ Phone::digits($phone) }}" class="flex items-center justify-between gap-3 rounded-[18px] border border-white/50 px-[22px] py-[18px] text-white hover:bg-white/10 hover:text-white">
                        <span class="flex flex-col gap-0.5"><span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold-pale">Teléfono</span><span class="text-[22px] font-medium">{{ Phone::format($phone) }}</span></span>
                        <span class="text-[20px]">→</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- 17. Footer --}}
    <footer class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-5 px-6 pt-12 pb-10 text-[13px] text-benya-muted-3">
        <div class="flex flex-col gap-1">
            <span class="text-[16px] tracking-[0.28em] text-benya-ink">BENYA SPA</span>
            <span>Estética, belleza y salud</span>
        </div>
        <div class="flex flex-wrap gap-[22px]">
            <a href="#" class="text-benya-muted-3">Facebook</a>
            <a href="#" class="text-benya-muted-3">Instagram</a>
            <span>© {{ now()->year }} Benya Spa</span>
        </div>
    </footer>

    {{-- Botón flotante WhatsApp --}}
    <a href="{{ $wa1Link }}" target="_blank" rel="noopener" class="fixed right-[22px] bottom-[22px] z-30 flex items-center gap-2.5 rounded-full bg-benya-whatsapp px-5 py-3.5 text-[15px] font-medium text-white shadow-fab hover:bg-benya-whatsapp-dark hover:text-white">
        <span class="size-[9px] rounded-full bg-[#bff2d2]"></span>WhatsApp
    </a>

    {{-- 18. Popup cupón de bienvenida --}}
    <livewire:landing.welcome-coupon-modal />
</div>
