<div>
    <x-benya.page-title subtitle="Al guardar, los precios se actualizan en la landing, el test y la venta de paquetes.">
        Precios de la web
        <x-slot:actions>
            <a href="{{ route('home') }}#packs" target="_blank" class="border-b border-benya-rose pb-0.5 text-[14px] font-medium">Ver landing</a>
        </x-slot:actions>
    </x-benya.page-title>

    <form wire:submit="save">
        <x-benya.card padding="px-7 py-2">
            @foreach ($rows as $key => [$label, $section])
                <div wire:key="p-{{ $key }}" class="grid grid-cols-1 items-center gap-3 border-b border-[#f3e6e2] py-4 last:border-b-0 sm:grid-cols-[minmax(0,1fr)_200px] sm:gap-5">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[16px] font-medium text-benya-cocoa">{{ $label }}</span>
                        <span class="text-[13px] text-benya-muted-3">{{ $section }}</span>
                    </div>
                    <div>
                        <x-benya.input type="number" step="0.1" min="0" prefix="S/" wire:model.live.debounce.400ms="prices.{{ $key }}" aria-label="Precio de {{ $label }}" />
                        @error('prices.'.$key)<span class="text-[12px] text-benya-err">{{ $message }}</span>@enderror
                    </div>
                </div>
            @endforeach
        </x-benya.card>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <x-benya.button type="submit" size="lg" wire:loading.attr="disabled">Guardar y publicar</x-benya.button>
            @if ($dirty)
                <x-benya.button variant="outline" wire:click="discard" class="!font-normal">Descartar cambios</x-benya.button>
            @endif
            <button type="button" wire:click="restore" wire:confirm="¿Restaurar todos los precios originales?" class="ml-auto cursor-pointer border-0 bg-transparent text-[13px] text-benya-muted-3 underline">Restaurar precios originales</button>
        </div>
    </form>
</div>
