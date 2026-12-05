@props(['stamps' => 0, 'size' => 'text-[12px]'])

@php($gift = config('benya.stamps_for_gift'))

<div {{ $attributes->class('grid grid-cols-5 gap-2.5') }}>
    @for ($i = 0; $i < $gift + 1; $i++)
        @if ($i === $gift)
            <div @class([
                'flex aspect-square items-center justify-center rounded-full border border-benya-gold-light',
                $size,
                'bg-benya-gold-light text-benya-cocoa' => $stamps >= $gift,
                'text-benya-gold-light' => $stamps < $gift,
            ])>Regalo</div>
        @elseif ($i < $stamps)
            <div class="flex aspect-square items-center justify-center rounded-full border border-benya-gold-light bg-benya-gold-light/20 text-benya-gold-light {{ $size }}">✓</div>
        @else
            <div class="flex aspect-square items-center justify-center rounded-full border border-white/25 text-[#9c847d] {{ $size }}">{{ $i + 1 }}</div>
        @endif
    @endfor
</div>
