@props(['date'])

<div {{ $attributes->class('flex w-16 shrink-0 flex-col items-center rounded-[14px] bg-benya-cream py-2.5') }}>
    <span class="text-[11px] uppercase tracking-[0.1em] text-benya-gold">{{ \App\Support\Fmt::monthShort($date) }}</span>
    <span class="font-display text-[30px] leading-none text-benya-cocoa">{{ \Illuminate\Support\Carbon::parse($date)->day }}</span>
</div>
