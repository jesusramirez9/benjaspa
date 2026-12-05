@use('App\Support\Fmt')
<div>
    <div class="mb-7 flex flex-col gap-1.5">
        <x-benya.eyebrow portal>Club Benya</x-benya.eyebrow>
        <h1 class="m-0 font-display text-[40px] font-medium text-benya-cocoa md:text-[48px]">Hola, {{ $client->firstName() }}</h1>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-5">
        {{-- Próxima sesión --}}
        <x-benya.card tone="rose" class="flex flex-col gap-3.5">
            <x-benya.eyebrow tone="pale" portal class="!font-normal">Próxima sesión</x-benya.eyebrow>
            @if ($next)
                <span class="font-display text-[38px] leading-[1.05]">{{ Fmt::dateLong($next->date) }}</span>
                <span class="text-[15px] text-benya-on-rose">{{ $next->time }} · {{ $next->service->name }}</span>
                <x-benya.badge tone="glass" class="self-start">{{ $next->status->label() }}</x-benya.badge>
            @else
                <span class="font-display text-[30px] leading-[1.1]">Aún no tienes sesiones separadas</span>
            @endif
            <a href="{{ route('client.appointments') }}" wire:navigate class="mt-auto self-start rounded-full bg-white px-5 py-[11px] text-[14px] font-medium text-benya-rose-dark hover:text-benya-rose-dark">Separar sesión</a>
        </x-benya.card>

        {{-- Paquete activo --}}
        <x-benya.card class="flex flex-col gap-3.5">
            <x-benya.eyebrow portal>Paquete activo</x-benya.eyebrow>
            @if ($package)
                <span class="font-display text-[28px] leading-[1.1] text-benya-cocoa">{{ $package->service->name }}</span>
                <div class="h-2.5 overflow-hidden rounded-full bg-benya-blush" role="progressbar" aria-valuenow="{{ $package->used_sessions }}" aria-valuemin="0" aria-valuemax="{{ $package->total_sessions }}">
                    <div class="h-full rounded-full bg-benya-rose" style="width: {{ $package->percent() }}%"></div>
                </div>
                <div class="flex justify-between text-[14px] text-benya-muted">
                    <span>{{ $package->used_sessions }} de {{ $package->total_sessions }} sesiones</span>
                    <span class="font-medium text-benya-rose">Te quedan {{ $package->remaining() }}</span>
                </div>
                @if ($package->remaining() <= 3)
                    <a href="{{ $renewLink }}" target="_blank" rel="noopener" class="mt-auto self-start border-b border-benya-rose pb-0.5 text-[14px] font-medium">Renovar mi paquete</a>
                @endif
            @else
                <span class="text-[15px] leading-[1.6] text-benya-muted">No tienes un paquete activo.</span>
                <a href="{{ route('home') }}#packs" class="self-start border-b border-benya-rose pb-0.5 text-[14px] font-medium">Ver paquetes</a>
            @endif
        </x-benya.card>

        {{-- Tarjeta de sellos --}}
        <x-benya.card tone="cocoa" class="flex flex-col gap-4">
            <div class="flex items-baseline justify-between">
                <span class="text-[12px] uppercase tracking-[0.2em] text-benya-gold-light">Mi tarjeta de sellos</span>
                <span class="text-[14px] text-benya-on-dark">{{ $profile->stamps }}/{{ config('benya.stamps_for_gift') }}</span>
            </div>
            <x-benya.stamp-card :stamps="$profile->stamps" size="text-[11px]" />
            <span class="text-[14px] leading-[1.5] text-benya-on-dark">
                @if ($profile->hasGiftSession())
                    ¡Tu próxima sesión es de regalo!
                @else
                    Te {{ $profile->stampsLeft() === 1 ? 'falta 1 sesión' : 'faltan '.$profile->stampsLeft().' sesiones' }} para tu sesión de regalo.
                @endif
            </span>
        </x-benya.card>
    </div>

    <div class="mt-5 grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-5">
        <x-benya.card class="flex flex-col gap-4">
            <x-benya.eyebrow portal>Mi progreso desde el inicio</x-benya.eyebrow>
            <div class="grid grid-cols-3 gap-3.5">
                @foreach ($stats as $stat)
                    <div class="flex flex-col gap-0.5">
                        <span class="font-display text-[30px] font-semibold leading-none whitespace-nowrap text-benya-rose sm:text-[34px]">{{ $stat['diff'] }}</span>
                        <span class="text-[13px] text-benya-muted-2">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('client.progress') }}" wire:navigate class="self-start border-b border-benya-rose pb-0.5 text-[14px] font-medium">Ver detalle</a>
        </x-benya.card>

        <x-benya.card class="flex flex-col gap-3.5">
            <div class="flex items-center justify-between gap-4">
                <x-benya.eyebrow portal>Recordatorios por WhatsApp</x-benya.eyebrow>
                <button type="button" wire:click="toggleReminders" role="switch" aria-checked="{{ $profile->reminders_enabled ? 'true' : 'false' }}" aria-label="Recordatorios por WhatsApp"
                    @class([
                        'flex h-7 w-12 shrink-0 cursor-pointer rounded-full border-0 p-[3px] transition-colors',
                        'justify-end bg-benya-whatsapp' => $profile->reminders_enabled,
                        'justify-start bg-[#d9c9c4]' => ! $profile->reminders_enabled,
                    ])>
                    <span class="block size-[22px] rounded-full bg-white"></span>
                </button>
            </div>
            <span class="text-[14px] text-benya-muted">{{ $profile->reminders_enabled ? 'Activados: te escribiremos un día antes de cada sesión.' : 'Desactivados.' }}</span>
            <div class="max-w-[420px] rounded-[14px] rounded-bl-[4px] bg-benya-ok-bg px-4 py-3.5 text-[14px] leading-[1.5] text-[#1f4d33]">
                {{ $next ? $next->reminderText() : 'Cuando separes una sesión, recibirás un mensaje como este.' }}
            </div>
        </x-benya.card>
    </div>
</div>
