<form wire:submit="submit" class="flex flex-col gap-4 rounded-[28px] border border-benya-line bg-white p-8">
    <x-benya.select label="Tratamiento" wire:model="service" :options="$services" :error="$errors->first('service')" />

    <div class="grid grid-cols-2 gap-3">
        <x-benya.input label="Fecha" type="date" wire:model="date" :min="$today" :error="$errors->first('date')" />
        <x-benya.select label="Hora" wire:model="time" :options="array_combine($times, $times)" :error="$errors->first('time')" />
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
        <x-benya.input label="Tu nombre" wire:model="name" placeholder="Nombre y apellido" :error="$errors->first('name')" />
        <x-benya.input label="Tu WhatsApp (opcional)" type="tel" wire:model="phone" placeholder="9XX XXX XXX" :error="$errors->first('phone')" />
    </div>

    <x-benya.consent wire:model="accepts_privacy" :error="$errors->first('accepts_privacy')" />

    <x-benya.button type="submit" size="lg" class="mt-1.5 w-full" wire:loading.attr="disabled">Enviar solicitud por WhatsApp</x-benya.button>

    @if ($waLink)
        <div class="flex flex-col gap-1.5 rounded-[14px] bg-benya-ok-bg px-4 py-3 text-[14px] text-benya-ok">
            <span>¡Listo! Registramos tu solicitud y te confirmaremos la disponibilidad.</span>
            <span>
                ¿No se abrió WhatsApp? <a href="{{ $waLink }}" target="_blank" rel="noopener" class="font-medium text-benya-ok underline">Ábrelo aquí</a>
                · <button type="button" wire:click="again" class="cursor-pointer font-medium underline">Hacer otra reserva</button>
            </span>
        </div>
    @endif
</form>
