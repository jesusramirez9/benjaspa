@use('App\Support\Fmt')
<div>
    <x-benya.page-title>Beneficios</x-benya.page-title>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,300px),1fr))] items-center gap-6 rounded-[22px] bg-benya-rose p-8 text-white">
        <div class="flex flex-col gap-2.5">
            <span class="text-[12px] uppercase tracking-[0.2em] text-benya-gold-pale">Refiere a una amiga</span>
            <span class="font-display text-[32px] leading-[1.1]">Ambas reciben una sesión extra</span>
            <span class="text-[14px] text-benya-on-rose">Amigas referidas: {{ $profile->referrals_count }}</span>
        </div>
        <div class="flex flex-col items-start gap-3">
            <span class="rounded-[14px] border border-dashed border-benya-gold-pale px-[18px] py-3 font-mono text-[22px] tracking-[0.12em] sm:text-[26px]">{{ $profile->referral_code }}</span>
            <x-benya.button :href="$shareLink" variant="white" target="_blank" rel="noopener" class="!px-[22px] !py-3">Compartir por WhatsApp</x-benya.button>
        </div>
    </div>

    <div class="mt-5 grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-5">
        <x-benya.card class="flex flex-col gap-3">
            <x-benya.eyebrow portal>Mis cupones</x-benya.eyebrow>
            @forelse ($coupons as $coupon)
                <div class="flex items-center justify-between gap-3 rounded-[14px] border border-dashed border-benya-input px-4 py-3.5">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-mono text-[15px] text-benya-cocoa">{{ $coupon->code }}</span>
                        <span class="text-[13px] text-benya-muted-2">{{ $coupon->description }}</span>
                    </div>
                    <x-benya.badge :tone="$coupon->isUsed() ? 'muted' : 'ok'">{{ $coupon->isUsed() ? 'Usado' : 'Disponible' }}</x-benya.badge>
                </div>
            @empty
                <span class="text-[14px] text-benya-muted-2">Aún no tienes cupones.</span>
            @endforelse
        </x-benya.card>

        <x-benya.card class="flex flex-col gap-3">
            <x-benya.eyebrow portal>Mis gift cards</x-benya.eyebrow>
            @forelse ($giftCards as $gift)
                <div class="flex items-end justify-between gap-3 rounded-2xl bg-gradient-to-br from-benya-rose-light to-benya-rose-dark px-[22px] py-5 text-white">
                    <div class="flex flex-col gap-1">
                        <span class="text-[12px] tracking-[0.24em]">BENJA SPA</span>
                        <span class="text-[13px] text-benya-on-rose">{{ $gift->purchaser_name ? 'Regalo de '.$gift->purchaser_name : 'Gift card' }} · {{ $gift->code }}</span>
                    </div>
                    <span class="font-display text-[36px] font-semibold leading-none text-benya-gold-pale">{{ $gift->amount ? Fmt::money($gift->amount) : $gift->service?->name }}</span>
                </div>
            @empty
                <span class="text-[14px] text-benya-muted-2">Aún no tienes gift cards.</span>
            @endforelse
        </x-benya.card>
    </div>
</div>
