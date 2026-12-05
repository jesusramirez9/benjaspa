@use('App\Support\Fmt')
<div>
    <x-benya.page-title>Mis sesiones</x-benya.page-title>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
        <x-benya.card padding="px-7 py-2">
            @forelse ($appointments as $a)
                <div wire:key="appt-{{ $a->id }}" class="flex flex-wrap items-center gap-5 border-b border-[#f3e6e2] py-5 last:border-b-0">
                    <x-benya.date-block :date="$a->date" />
                    <div class="flex min-w-[160px] flex-1 flex-col gap-[3px]">
                        <span class="text-[16px] font-medium text-benya-cocoa">{{ $a->service->name }}</span>
                        <span class="text-[14px] text-benya-muted-2">{{ ucfirst(Fmt::weekday($a->date)) }} · {{ $a->time }}</span>
                    </div>
                    <x-benya.badge :tone="$a->status->tone()">{{ $a->status->label() }}</x-benya.badge>
                    <button type="button" wire:click="cancel({{ $a->id }})" wire:confirm="¿Cancelar esta sesión?" class="cursor-pointer border-0 bg-transparent text-[13px] text-benya-muted-3 underline">Cancelar</button>
                </div>
            @empty
                <p class="m-0 py-5 text-benya-muted-2">No tienes sesiones separadas.</p>
            @endforelse
        </x-benya.card>

        <x-benya.card>
            <form wire:submit="book" class="flex flex-col gap-3.5">
                <span class="font-display text-[28px] text-benya-cocoa">Separar nueva sesión</span>
                <x-benya.select label="Tratamiento" wire:model="serviceId" :options="$options" :error="$errors->first('serviceId')" />
                <div class="grid grid-cols-2 gap-3">
                    <x-benya.input label="Fecha" type="date" wire:model="date" :min="$today" :error="$errors->first('date')" />
                    <x-benya.select label="Hora" wire:model="time" :options="array_combine($times, $times)" :error="$errors->first('time')" />
                </div>
                <x-benya.button type="submit" size="lg" class="w-full" wire:loading.attr="disabled">Separar</x-benya.button>
                <span class="text-[13px] leading-[1.5] text-benya-muted-2">El spa confirmará tu sesión y te llegará un recordatorio por WhatsApp un día antes.</span>
            </form>
        </x-benya.card>
    </div>
</div>
