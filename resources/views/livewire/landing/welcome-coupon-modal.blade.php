<div>
    @if ($enabled)
        <div
            x-data="{
                open: false,
                close() {
                    this.open = false;
                    document.cookie = 'benya_coupon_closed=1; max-age=31536000; path=/; SameSite=Lax';
                }
            }"
            x-init="if (! document.cookie.includes('benya_coupon_closed=')) setTimeout(() => open = true, 6000)"
            x-on:keydown.escape.window="close()"
        >
            <div x-show="open" x-cloak x-transition.opacity x-on:click.self="close()"
                class="fixed inset-0 z-40 flex items-center justify-center bg-[rgba(62,35,30,0.45)] p-5" role="dialog" aria-modal="true" aria-labelledby="coupon-title">
                <div class="relative flex w-full max-w-[440px] flex-col gap-4 rounded-[28px] bg-benya-cream px-[34px] pt-10 pb-8 text-center">
                    <button type="button" x-on:click="close()" class="absolute top-3.5 right-4 cursor-pointer border-0 bg-transparent p-1.5 text-[22px] text-benya-muted-3" aria-label="Cerrar">×</button>
                    <x-benya.eyebrow>Bienvenida a Benja Spa</x-benya.eyebrow>
                    <h3 id="coupon-title" class="m-0 font-display text-[40px] font-medium leading-[1.05] text-benya-cocoa"><em class="text-benya-rose">10% de descuento</em> en tu primera cita</h3>

                    @if (! $sent)
                        <form wire:submit="submit" class="flex flex-col gap-4">
                            <p class="m-0 text-[15px] leading-[1.55] text-benya-muted">Déjanos tu nombre y WhatsApp y recibe tu cupón al instante.</p>
                            <input type="text" wire:model="name" placeholder="Tu nombre" class="rounded-[12px] border border-benya-input bg-white px-[14px] py-[13px] text-[15px] text-benya-cocoa outline-none focus:border-benya-rose">
                            <input type="tel" wire:model="phone" placeholder="Tu número de WhatsApp" class="rounded-[12px] border border-benya-input bg-white px-[14px] py-[13px] text-[15px] text-benya-cocoa outline-none focus:border-benya-rose">
                            <x-benya.consent wire:model="accepts_privacy" />
                            @if ($errors->any())
                                <span class="rounded-[10px] bg-benya-err-bg px-[14px] py-2.5 text-[14px] text-benya-err">{{ $errors->first() }}</span>
                            @endif
                            <x-benya.button type="submit" size="lg" class="w-full" wire:loading.attr="disabled">Quiero mi cupón</x-benya.button>
                        </form>
                    @else
                        <div x-init="document.cookie = 'benya_coupon_closed=1; max-age=31536000; path=/; SameSite=Lax'" class="flex flex-col gap-4">
                            <p class="m-0 text-[15px] text-benya-muted">Tu código de bienvenida es</p>
                            <span class="rounded-[14px] border border-dashed border-benya-rose p-3.5 font-mono text-[28px] tracking-[0.15em] text-benya-rose">{{ $code }}</span>
                            <x-benya.button :href="$couponLink" size="lg" target="_blank" rel="noopener" class="w-full">Usarlo ahora por WhatsApp</x-benya.button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
