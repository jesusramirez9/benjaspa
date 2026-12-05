@use('App\Support\Fmt')
<div>
    <x-benya.page-title>Mi progreso</x-benya.page-title>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        @foreach ($stats as $stat)
            <x-benya.card padding="p-6" class="flex flex-col gap-2">
                <x-benya.eyebrow portal>{{ $stat['label'] }}</x-benya.eyebrow>
                <span class="font-display text-[38px] font-semibold leading-none whitespace-nowrap text-benya-rose">{{ $stat['diff'] }}</span>
                <span class="text-[14px] text-benya-muted-2">{{ $stat['start'] }} → {{ $stat['now'] }}</span>
            </x-benya.card>
        @endforeach
    </div>

    <x-benya.card class="mt-5">
        <x-benya.eyebrow portal>Cintura por sesión (cm)</x-benya.eyebrow>
        @if ($bars->isEmpty())
            <p class="mt-5 mb-0 text-[15px] text-benya-muted-2">Aún no hay medidas registradas. El spa las anotará en tu próxima sesión.</p>
        @else
            <div class="overflow-x-auto">
                <div class="min-w-[420px]">
                    <div class="mt-5 flex h-[200px] items-end gap-3.5 border-b border-benya-line-2">
                        @foreach ($bars as $bar)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                                <span class="text-[13px] font-medium text-benya-cocoa">{{ $bar['value'] }}</span>
                                <div @class(['w-full max-w-14 rounded-t-[10px]', 'bg-benya-rose' => $loop->last, 'bg-[#e8c8c2]' => ! $loop->last]) style="height: {{ round($bar['height']) }}px"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 flex gap-3.5">
                        @foreach ($bars as $bar)
                            <span class="flex-1 text-center text-[12px] text-benya-muted-2">{{ $bar['label'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </x-benya.card>

    @if ($rows->isNotEmpty())
        <x-benya.card padding="px-7 py-2" class="mt-5">
            <div class="grid grid-cols-4 border-b border-[#f3e6e2] py-4 text-[12px] uppercase tracking-[0.12em] text-benya-gold">
                <span>Fecha</span><span>Cintura</span><span>Abdomen</span><span>Peso</span>
            </div>
            @foreach ($rows as $m)
                <div class="grid grid-cols-4 border-b border-[#f3e6e2] py-3.5 text-[15px] text-benya-cocoa last:border-b-0">
                    <span class="text-benya-muted-2">{{ Fmt::dateShort($m->measured_at) }}</span>
                    <span>{{ Fmt::number($m->waist) }} cm</span>
                    <span>{{ Fmt::number($m->abdomen) }} cm</span>
                    <span>{{ Fmt::number($m->weight) }} kg</span>
                </div>
            @endforeach
        </x-benya.card>
    @endif
</div>
