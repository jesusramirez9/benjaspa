<div class="flex flex-col gap-3.5 rounded-[28px] border border-benya-line bg-white p-8">
    @if (! $sent)
        <form wire:submit="submit" class="flex flex-col gap-3.5">
            <x-benya.input label="Nombre" wire:model="name" autocomplete="name" />
            <div class="grid grid-cols-2 gap-3">
                <x-benya.input label="WhatsApp" type="tel" wire:model="phone" placeholder="9XX XXX XXX" />
                <x-benya.input label="Correo (opcional)" type="email" wire:model="email" />
            </div>
            <x-benya.select label="Servicio de interés" wire:model="service" :options="array_combine($services, $services)" />
            <x-benya.input label="Mensaje" type="textarea" wire:model="message" />
            <x-benya.consent wire:model="accepts_privacy" />

            @if ($errors->any())
                <span class="rounded-[10px] bg-benya-err-bg px-[14px] py-2.5 text-[14px] text-benya-err" role="alert">{{ $errors->first() }}</span>
            @endif

            <x-benya.button type="submit" size="lg" class="mt-1 w-full" wire:loading.attr="disabled">Enviar consulta</x-benya.button>
        </form>
    @else
        <span class="text-[12px] font-medium uppercase tracking-[0.2em] text-benya-gold">Consulta enviada</span>
        <span class="font-display text-[34px] leading-[1.1] text-benya-cocoa">Gracias, {{ $firstName }}. Te responderemos muy pronto.</span>
        <button type="button" wire:click="again" class="cursor-pointer self-start border-0 border-b border-benya-rose bg-transparent p-0 pb-0.5 text-[14px] font-medium text-benya-rose">Enviar otra consulta</button>
    @endif
</div>
