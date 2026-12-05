<section id="test" class="px-6 pt-20 pb-10">
    <div class="mx-auto grid max-w-[1200px] grid-cols-[repeat(auto-fit,minmax(min(100%,420px),1fr))] gap-12 rounded-[36px] border border-benya-line bg-white px-6 py-10 sm:px-12 sm:py-14">
        <div class="flex flex-col gap-[22px]">
            <x-benya.eyebrow>Test rápido</x-benya.eyebrow>
            <h2 class="m-0 font-display text-[clamp(36px,4.2vw,50px)] font-medium leading-[1.05] text-benya-cocoa">¿Qué tratamiento es <em class="text-benya-rose">para mí?</em></h2>
            <p class="m-0 text-[15px] leading-[1.6] text-benya-muted">Elige lo que más quieres mejorar y te recomendamos el programa ideal.</p>
            <div class="flex flex-wrap gap-2.5">
                @foreach ($options as $i => $option)
                    <button type="button" wire:click="pick({{ $i }})" @class([
                        'cursor-pointer rounded-full border px-[18px] py-[11px] text-[14px] transition-colors',
                        'border-benya-rose bg-benya-rose text-white' => $selected === $i,
                        'border-benya-input bg-white text-benya-body hover:bg-benya-blush-2' => $selected !== $i,
                    ])>{{ $option['label'] }}</button>
                @endforeach
            </div>
        </div>

        <div class="flex min-h-[280px] flex-col justify-center gap-4 rounded-[26px] bg-benya-cream p-[34px]" wire:loading.class="opacity-60" wire:target="pick">
            @if ($result)
                <span class="text-[12px] font-medium uppercase tracking-[0.2em] text-benya-gold">Te recomendamos</span>
                <h3 class="m-0 font-display text-[36px] font-semibold leading-[1.05] text-benya-cocoa">{{ $result['name'] }}</h3>
                <p class="m-0 text-[15px] leading-[1.6] text-benya-muted">{{ $result['why'] }}</p>
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-benya-line-2 pt-3.5">
                    <div class="flex flex-col">
                        <span class="text-[13px] text-benya-muted-2">{{ $result['detail'] }}</span>
                        <x-benya.price :amount="$price" />
                    </div>
                    <x-benya.button wire:click="book">Reservar este tratamiento</x-benya.button>
                </div>
            @else
                <span class="text-center font-display text-[26px] italic text-[#a07a72]">Elige una opción para ver tu recomendación</span>
            @endif
        </div>
    </div>
</section>
