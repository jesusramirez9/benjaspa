<div>
    <h1 class="m-0 mb-2 font-display text-[40px] font-medium leading-[1.05] text-benya-cocoa md:text-[48px]">Cuidados después de tu sesión</h1>
    <p class="m-0 mb-7 text-[15px] text-benya-muted">Sigue estas recomendaciones para potenciar tus resultados.</p>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-5">
        @foreach ($guides as ['guide' => $guide, 'mine' => $mine])
            <div @class(['flex flex-col gap-3.5 rounded-[22px] border bg-white p-7', 'border-benya-rose' => $mine, 'border-benya-line' => ! $mine])>
                <div class="flex items-center justify-between gap-2.5">
                    <span class="font-display text-[28px] text-benya-cocoa">{{ $guide->title }}</span>
                    @if ($mine)
                        <span class="rounded-full bg-benya-rose px-2.5 py-1 text-[12px] whitespace-nowrap text-white">Tu tratamiento</span>
                    @endif
                </div>
                @foreach ($guide->items as $item)
                    <span class="border-l-2 border-benya-gold-light pl-3.5 text-[15px] leading-[1.5] text-benya-body">{{ $item }}</span>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
