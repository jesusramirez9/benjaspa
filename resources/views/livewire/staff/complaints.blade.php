@use('App\Enums\ComplaintStatus')
@use('App\Support\Fmt')
<div>
    <x-benya.page-title subtitle="Hojas recibidas desde la web. La ley exige responder en un máximo de {{ config('benya.complaint_response_days') }} días hábiles.">
        Libro de Reclamaciones
        <x-slot:actions>
            <span class="text-[14px] text-benya-muted-2">{{ $complaints->count() }} hojas · {{ $pendingCount }} pendientes</span>
        </x-slot:actions>
    </x-benya.page-title>

    @if (! $provider['ruc'] || ! $provider['email'])
        <div class="mb-6 rounded-[16px] bg-benya-err-bg px-5 py-4 text-[14px] text-benya-err">
            Faltan datos legales (razón social, RUC o correo para reclamos).
            @can('manage-site')<a href="{{ route('panel.contact') }}" class="font-medium text-benya-err underline">Complétalos en Contacto y horarios</a>.@endcan
        </div>
    @endif

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] items-start gap-6">
        <div class="flex flex-col gap-1 rounded-[22px] border border-benya-line bg-white p-2.5">
            @forelse ($complaints as $c)
                @php $overdue = $c->isOverdue(); @endphp
                <button type="button" wire:key="c-{{ $c->id }}" wire:click="select({{ $c->id }})" @class([
                    'flex cursor-pointer flex-col gap-1 rounded-[14px] border-0 p-3.5 text-left',
                    'bg-benya-blush-2' => $selectedId === $c->id,
                    'bg-transparent hover:bg-benya-cream' => $selectedId !== $c->id,
                ])>
                    <span class="flex min-w-0 items-center justify-between gap-2.5">
                        <span @class(['flex min-w-0 items-center gap-2 text-[15px] text-benya-cocoa', 'font-semibold' => $c->status === ComplaintStatus::Pending])>
                            <span @class(['size-2 shrink-0 rounded-full', 'bg-benya-rose' => $c->status === ComplaintStatus::Pending])></span>
                            <span class="truncate">{{ $c->name }}</span>
                        </span>
                        <span class="font-mono text-[12px] whitespace-nowrap text-benya-muted-3">{{ $c->code }}</span>
                    </span>
                    <span class="text-[12px] text-benya-gold">{{ $c->type->label() }} · {{ Fmt::dateShort($c->created_at) }}</span>
                    @if ($c->status === ComplaintStatus::Pending)
                        <span @class(['text-[12px]', 'font-medium text-benya-err' => $overdue, 'text-benya-muted-2' => ! $overdue])>
                            {{ $overdue ? 'Plazo vencido el' : 'Responder antes del' }} {{ $c->dueDate()->format('d/m/Y') }}
                        </span>
                    @endif
                </button>
            @empty
                <p class="m-0 px-3.5 py-5 text-[14px] text-benya-muted-2">No hay reclamos registrados.</p>
            @endforelse
        </div>

        @if ($selected)
            <x-benya.card padding="p-8" class="flex flex-col gap-[18px]">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="font-display text-[30px] leading-[1.1] text-benya-cocoa">{{ $selected->type->label() }} {{ $selected->code }}</span>
                        <span class="text-[14px] text-benya-muted-2">Recibido el {{ $selected->created_at->format('d/m/Y H:i') }} · plazo hasta el {{ $selected->dueDate()->format('d/m/Y') }}</span>
                    </div>
                    <x-benya.badge :tone="$selected->isOverdue() ? 'err' : $selected->status->tone()">{{ $selected->isOverdue() ? 'Vencido' : $selected->status->label() }}</x-benya.badge>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-benya-line-2">
                    @include('complaints._sheet', ['complaint' => $selected])
                </div>

                @if ($selected->status === ComplaintStatus::Pending)
                    <form wire:submit="respond" class="flex flex-col gap-3">
                        <x-benya.input label="Respuesta al consumidor (se envía a {{ $selected->email }})" type="textarea" rows="5" wire:model="response" surface="white" :error="$errors->first('response')" />
                        <x-benya.button type="submit" class="self-start" wire:loading.attr="disabled" wire:confirm="¿Enviar esta respuesta al consumidor? Quedará registrada en el libro.">Enviar respuesta</x-benya.button>
                    </form>
                @else
                    <p class="m-0 text-[13px] text-benya-muted-2">Respondido el {{ $selected->responded_at?->format('d/m/Y H:i') }}@if ($selected->respondedBy) por {{ $selected->respondedBy->name }}@endif.</p>
                @endif
            </x-benya.card>
        @else
            <div class="flex min-h-[260px] items-center justify-center rounded-[22px] border border-dashed border-benya-input p-8">
                <span class="font-display text-[24px] italic text-[#a07a72]">Selecciona una hoja para revisarla</span>
            </div>
        @endif
    </div>
</div>
