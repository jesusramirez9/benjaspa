@use('App\Support\Fmt')
<div>
    <x-benya.page-title>Mis recibos</x-benya.page-title>

    <x-benya.card padding="px-7 py-2" class="overflow-x-auto">
        <div class="min-w-[640px]">
            <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,0.8fr)_minmax(0,2.4fr)_minmax(0,0.8fr)_minmax(0,1fr)_72px] gap-3 border-b border-[#f3e6e2] py-4 text-[12px] uppercase tracking-[0.12em] text-benya-gold">
                <span>N.º</span><span>Fecha</span><span>Concepto</span><span>Pago</span><span>Monto</span><span></span>
            </div>
            @forelse ($receipts as $r)
                <div wire:key="r-{{ $r->id }}" class="grid grid-cols-[minmax(0,1fr)_minmax(0,0.8fr)_minmax(0,2.4fr)_minmax(0,0.8fr)_minmax(0,1fr)_72px] items-center gap-3 border-b border-[#f3e6e2] py-4 text-[15px] text-benya-cocoa last:border-b-0">
                    <span class="font-mono text-[13px] whitespace-nowrap">{{ $r->number }}</span>
                    <span class="text-benya-muted-2">{{ Fmt::dateShort($r->issued_at) }}</span>
                    <span>{{ $r->concept }}</span>
                    <span class="text-benya-muted-2">{{ $r->payment_method->label() }}</span>
                    <span class="font-medium whitespace-nowrap">{{ Fmt::money($r->amount) }}</span>
                    <button type="button" wire:click="open({{ $r->id }})" class="cursor-pointer rounded-full border border-benya-input bg-transparent px-3 py-1.5 text-[13px] text-benya-rose">Ver</button>
                </div>
            @empty
                <p class="m-0 py-5 text-benya-muted-2">Aún no tienes recibos.</p>
            @endforelse
        </div>
    </x-benya.card>

    @if ($open)
        <div wire:click.self="close" x-on:keydown.escape.window="$wire.close()" class="fixed inset-0 z-40 flex items-center justify-center bg-[rgba(62,35,30,0.45)] p-5" role="dialog" aria-modal="true">
            <div class="flex w-full max-w-[420px] flex-col gap-[18px] rounded-[20px] bg-white p-9">
                <div class="flex items-start justify-between">
                    <x-benya.logo size="text-[16px]" />
                    <span class="font-mono text-[13px] text-benya-muted-2">{{ $open->number }}</span>
                </div>
                <div class="flex flex-col gap-2.5 border-y border-dashed border-benya-input py-4 text-[14px] text-benya-body">
                    <div class="flex justify-between"><span>Clienta</span><span class="text-benya-cocoa">{{ auth()->user()->name }}</span></div>
                    <div class="flex justify-between"><span>Fecha</span><span class="text-benya-cocoa">{{ Fmt::dateLong($open->issued_at) }}</span></div>
                    <div class="flex justify-between gap-5"><span>Concepto</span><span class="text-right text-benya-cocoa">{{ $open->concept }}</span></div>
                    <div class="flex justify-between"><span>Medio de pago</span><span class="text-benya-cocoa">{{ $open->payment_method->label() }}</span></div>
                </div>
                <div class="flex items-baseline justify-between">
                    <span class="text-[14px] text-benya-muted-2">Total</span>
                    <x-benya.price :amount="$open->amount" />
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <x-benya.button :href="route('receipts.pdf', $open)" variant="secondary">Descargar PDF</x-benya.button>
                    <x-benya.button wire:click="close">Cerrar</x-benya.button>
                </div>
            </div>
        </div>
    @endif
</div>
