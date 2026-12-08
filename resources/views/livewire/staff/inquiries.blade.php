@use('App\Support\Fmt')
@use('App\Support\Phone')
@use('App\Support\WhatsAppLink')
<div>
    <x-benya.page-title>
        Consultas
        <x-slot:actions>
            <span class="text-[14px] text-benya-muted-2">{{ $inquiries->count() }} consultas · {{ $newCount }} nuevas</span>
        </x-slot:actions>
    </x-benya.page-title>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] items-start gap-6">
        <div class="flex flex-col gap-1 rounded-[22px] border border-benya-line bg-white p-2.5">
            @forelse ($inquiries as $m)
                @php $isNew = $m->status === \App\Enums\InquiryStatus::New; @endphp
                <button type="button" wire:key="m-{{ $m->id }}" wire:click="select({{ $m->id }})" @class([
                    'flex cursor-pointer flex-col gap-1 rounded-[14px] border-0 p-3.5 text-left',
                    'bg-benya-blush-2' => $selectedId === $m->id,
                    'bg-transparent hover:bg-benya-cream' => $selectedId !== $m->id,
                ])>
                    <span class="flex min-w-0 items-center justify-between gap-2.5">
                        <span @class(['flex min-w-0 items-center gap-2 text-[15px] text-benya-cocoa', 'font-semibold' => $isNew])>
                            <span @class(['size-2 shrink-0 rounded-full', 'bg-benya-rose' => $isNew])></span>
                            <span class="truncate">{{ $m->name }}</span>
                        </span>
                        <span class="text-[12px] whitespace-nowrap text-benya-muted-3">{{ Fmt::dateShort($m->created_at) }} · {{ $m->created_at->format('H:i') }}</span>
                    </span>
                    <span class="text-[12px] text-benya-gold">{{ $m->service_label }}</span>
                    <span class="text-[13px] leading-[1.45] text-benya-muted-2">{{ \Illuminate\Support\Str::limit($m->message, 70) }}</span>
                </button>
            @empty
                <p class="m-0 px-3.5 py-5 text-[14px] text-benya-muted-2">No hay consultas todavía.</p>
            @endforelse
        </div>

        @if ($selected)
            @php
                $first = \Illuminate\Support\Str::before($selected->name, ' ');
                $waReply = WhatsAppLink::to($selected->phone, 'Hola '.$first.', gracias por escribir a Benja Spa. Sobre tu consulta de '.$selected->service_label.': ');
                $mailReply = 'mailto:'.$selected->email.'?subject='.rawurlencode('Tu consulta en Benja Spa').'&body='.rawurlencode('Hola '.$first.",\n\nGracias por escribirnos. ");
            @endphp
            <x-benya.card padding="p-8" class="flex flex-col gap-[18px]">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="font-display text-[34px] leading-[1.1] text-benya-cocoa">{{ $selected->name }}</span>
                        <span class="text-[14px] text-benya-muted-2">{{ collect([$selected->phone ? Phone::format($selected->phone) : null, $selected->email])->filter()->implode(' · ') }}</span>
                    </div>
                    <x-benya.badge :tone="$selected->status->tone()">{{ $selected->status->label() }}</x-benya.badge>
                </div>
                <div class="flex flex-wrap gap-6 text-[14px] text-benya-muted-2">
                    <span>Servicio: <span class="text-benya-cocoa">{{ $selected->service_label }}</span></span>
                    <span>Recibida: <span class="text-benya-cocoa">{{ Fmt::dateLong($selected->created_at) }} · {{ $selected->created_at->format('H:i') }}</span></span>
                </div>
                <p class="m-0 rounded-2xl bg-benya-cream px-[22px] py-5 text-[17px] leading-[1.65] whitespace-pre-line text-benya-cocoa">{{ $selected->message }}</p>
                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($selected->phone)
                        <x-benya.button variant="whatsapp" :href="$waReply" target="_blank" rel="noopener" class="!px-5 !py-3">Responder por WhatsApp</x-benya.button>
                    @endif
                    @if ($selected->email)
                        <x-benya.button variant="secondary" :href="$mailReply" class="!px-5 !py-[11px]">Responder por correo</x-benya.button>
                    @endif
                    @if ($selected->status !== \App\Enums\InquiryStatus::Answered)
                        <x-benya.button variant="outline" wire:click="markAnswered" class="!px-5 !py-[11px] !font-normal">Marcar como respondida</x-benya.button>
                    @endif
                    <button type="button" wire:click="delete" wire:confirm="¿Eliminar esta consulta?" class="ml-auto cursor-pointer border-0 bg-transparent text-[13px] text-benya-err underline">Eliminar</button>
                </div>
            </x-benya.card>
        @else
            <div class="flex min-h-[260px] items-center justify-center rounded-[22px] border border-dashed border-benya-input p-8">
                <span class="font-display text-[24px] italic text-[#a07a72]">Selecciona una consulta para leerla</span>
            </div>
        @endif
    </div>
</div>
