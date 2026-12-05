@use('App\Support\Fmt')
@use('App\Support\Phone')
<div>
    <x-benya.page-title>Clientas</x-benya.page-title>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[260px_minmax(0,1fr)]">
        <div class="flex flex-col gap-1 rounded-[22px] border border-benya-line bg-white p-2.5">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Buscar clienta…" aria-label="Buscar clienta"
                class="mb-1 rounded-[12px] border border-benya-input bg-benya-cream px-3 py-2.5 text-[14px] text-benya-cocoa outline-none focus:border-benya-rose">
            @forelse ($clients as $c)
                <button type="button" wire:key="c-{{ $c->id }}" wire:click="select({{ $c->id }})" @class([
                    'flex cursor-pointer flex-col gap-0.5 rounded-[14px] border-0 px-3.5 py-3 text-left',
                    'bg-benya-blush-2' => $selected?->id === $c->id,
                    'bg-transparent hover:bg-benya-cream' => $selected?->id !== $c->id,
                ])>
                    <span class="text-[15px] font-medium text-benya-cocoa">{{ $c->name }}</span>
                    <span class="text-[12px] text-benya-muted-2">{{ $c->profile?->stamps ?? 0 }}/{{ config('benya.stamps_for_gift') }} sellos · {{ $c->packages->isNotEmpty() ? 'Paquete activo' : 'Sin paquete' }}</span>
                </button>
            @empty
                <p class="m-0 px-3.5 py-4 text-[14px] text-benya-muted-2">No se encontraron clientas.</p>
            @endforelse
        </div>

        @if ($selected)
            <div class="flex flex-col gap-5">
                <x-benya.card class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-5">
                    <div class="flex flex-col gap-1">
                        <span class="font-display text-[30px] leading-[1.1] text-benya-cocoa">{{ $selected->name }}</span>
                        <span class="text-[14px] break-all text-benya-muted-2">{{ $selected->email }} · {{ Phone::format($selected->phone) }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold">Sellos</span>
                        <span class="font-display text-[30px] font-semibold leading-none text-benya-rose">{{ $selected->profile?->stamps ?? 0 }}/{{ config('benya.stamps_for_gift') }}</span>
                        <span class="text-[13px] text-benya-muted-2">{{ $selected->profile?->hasGiftSession() ? 'Próxima sesión: regalo' : 'Faltan '.($selected->profile?->stampsLeft() ?? 9).' para regalo' }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold">Paquete</span>
                        <span class="text-[15px] text-benya-cocoa">{{ $package ? $package->service->name.' · '.$package->used_sessions.'/'.$package->total_sessions : 'Sin paquete activo' }}</span>
                    </div>
                </x-benya.card>

                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,340px),1fr))] items-start gap-5">
                    <livewire:staff.register-session-form :client-id="$selected->id" :key="'rs-'.$selected->id" />

                    <div class="flex flex-col gap-5">
                        <livewire:staff.sell-package-form :client-id="$selected->id" :key="'sp-'.$selected->id" />

                        <x-benya.card padding="px-7 py-[22px]" class="flex flex-col gap-2.5">
                            <span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold">Últimos recibos</span>
                            @forelse ($receipts as $r)
                                <div class="flex justify-between gap-3 border-b border-[#f3e6e2] py-1.5 text-[14px] text-benya-cocoa last:border-b-0">
                                    <a href="{{ route('receipts.pdf', $r) }}" class="text-benya-cocoa hover:text-benya-rose" title="Descargar PDF {{ $r->number }}">{{ Fmt::dateShort($r->issued_at) }} · {{ $r->concept }}</a>
                                    <span class="font-medium whitespace-nowrap">{{ Fmt::money($r->amount) }}</span>
                                </div>
                            @empty
                                <span class="text-[14px] text-benya-muted-2">Sin recibos todavía.</span>
                            @endforelse
                        </x-benya.card>
                    </div>
                </div>
            </div>
        @else
            <div class="flex min-h-[260px] items-center justify-center rounded-[22px] border border-dashed border-benya-input p-8">
                <span class="font-display text-[24px] italic text-[#a07a72]">Aún no hay clientas registradas</span>
            </div>
        @endif
    </div>
</div>
