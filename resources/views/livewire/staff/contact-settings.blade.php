<div>
    <x-benya.page-title subtitle="Al guardar se actualizan los botones de WhatsApp, la sección de contacto, el mapa y los horarios de la web.">
        Contacto y horarios
        <x-slot:actions>
            <a href="{{ route('home') }}#ubicacion" target="_blank" class="border-b border-benya-rose pb-0.5 text-[14px] font-medium">Ver landing</a>
        </x-slot:actions>
    </x-benya.page-title>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,380px),1fr))] items-start gap-5">
        <form wire:submit="save" class="flex flex-col gap-5">
            @foreach ($groups as $title => $fields)
                <x-benya.card padding="px-7 py-[26px]" class="flex flex-col gap-3.5">
                    <x-benya.eyebrow portal>{{ $title }}</x-benya.eyebrow>
                    @foreach ($fields as [$key, $label, $hint, $placeholder])
                        <label class="flex flex-col gap-1.5 text-[14px] font-medium text-benya-cocoa">
                            {{ $label }}
                            <input type="text" placeholder="{{ $placeholder }}"
                                @if (in_array($key, ['address', 'address_reference'])) wire:model.live.debounce.600ms="form.{{ $key }}" @else wire:model.live.debounce.300ms="form.{{ $key }}" @endif
                                class="rounded-[12px] border border-benya-input bg-benya-cream px-[14px] py-3 text-[15px] font-normal text-benya-cocoa outline-none focus:border-benya-rose focus:ring-2 focus:ring-benya-rose/15">
                            @if ($hint)<span class="text-[12px] font-normal text-benya-muted-3">{{ $hint }}</span>@endif
                            @error('form.'.$key)<span class="text-[12px] font-normal text-benya-err">{{ $message }}</span>@enderror
                        </label>
                    @endforeach
                </x-benya.card>
            @endforeach

            <x-benya.card padding="px-7 py-[26px]" class="flex flex-col gap-3.5">
                <x-benya.eyebrow portal>Secciones de la web</x-benya.eyebrow>
                @foreach ($toggles as $key => $label)
                    <label class="flex cursor-pointer items-center justify-between gap-4 text-[15px] text-benya-cocoa">
                        {{ $label }}
                        <input type="checkbox" wire:model.live="form.{{ $key }}" class="peer sr-only">
                        <span class="flex h-7 w-12 shrink-0 justify-start rounded-full bg-[#d9c9c4] p-[3px] transition-colors peer-checked:justify-end peer-checked:bg-benya-whatsapp peer-focus-visible:ring-2 peer-focus-visible:ring-benya-rose/30">
                            <span class="block size-[22px] rounded-full bg-white"></span>
                        </span>
                    </label>
                @endforeach
            </x-benya.card>

            <div class="flex flex-wrap items-center gap-3">
                <x-benya.button type="submit" size="lg" wire:loading.attr="disabled">Guardar y publicar</x-benya.button>
                @if ($dirty)
                    <x-benya.button variant="outline" wire:click="discard" class="!font-normal">Descartar cambios</x-benya.button>
                @endif
            </div>
        </form>

        <x-benya.card padding="p-[22px]" class="sticky top-6 flex flex-col gap-3">
            <x-benya.eyebrow portal>Vista previa del mapa</x-benya.eyebrow>
            @if ($mapSrc)
                <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-benya-blush-3">
                    <iframe src="{{ $mapSrc }}" title="Mapa" loading="lazy" class="absolute inset-0 size-full border-0"></iframe>
                </div>
            @else
                <div class="placeholder-stripes flex aspect-[4/3] items-center justify-center rounded-2xl">
                    <span class="rounded-lg bg-benya-cream px-3 py-2 font-mono text-[12px] text-benya-muted-3">escribe la dirección para ver el mapa</span>
                </div>
            @endif
        </x-benya.card>
    </div>
</div>
