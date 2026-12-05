<div>
    <x-benya.page-title>Agenda</x-benya.page-title>

    <x-benya.card padding="px-7 py-2">
        @forelse ($appointments as $a)
            <div wire:key="a-{{ $a->id }}" class="flex flex-wrap items-center gap-5 border-b border-[#f3e6e2] py-[18px] last:border-b-0">
                <x-benya.date-block :date="$a->date" />
                <div class="flex min-w-[200px] flex-1 flex-col gap-[3px]">
                    <span class="text-[16px] font-medium text-benya-cocoa">
                        {{ $a->clientName() }}
                        @unless ($a->user_id)<span class="text-[12px] font-normal text-benya-muted-3">· reserva web</span>@endunless
                    </span>
                    <span class="text-[14px] text-benya-muted-2">{{ $a->time }} · {{ $a->service->name }}</span>
                </div>
                <x-benya.badge :tone="$a->status->tone()">{{ $a->status->label() }}</x-benya.badge>
                @if ($a->status === \App\Enums\AppointmentStatus::Pending)
                    <x-benya.button size="sm" wire:click="confirm({{ $a->id }})">Confirmar</x-benya.button>
                @endif
                @if ($a->clientPhone())
                    <a href="{{ $a->reminderLink() }}" target="_blank" rel="noopener" class="rounded-full border border-benya-whatsapp px-3.5 py-[7px] text-[13px] text-benya-whatsapp-dark hover:text-benya-whatsapp-dark">Enviar recordatorio</a>
                @endif
                @if ($a->user_id)
                    <a href="{{ route('panel.clients', ['clienta' => $a->user_id]) }}" wire:navigate class="text-[13px] underline">Ver ficha</a>
                @endif
                <button type="button" wire:click="cancel({{ $a->id }})" wire:confirm="¿Cancelar esta cita?" class="cursor-pointer border-0 bg-transparent text-[13px] text-benya-muted-3 underline">Cancelar</button>
            </div>
        @empty
            <p class="m-0 py-5 text-benya-muted-2">No hay citas próximas.</p>
        @endforelse
    </x-benya.card>
</div>
