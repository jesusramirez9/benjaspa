@props(['tone' => 'gold', 'portal' => false])

@php
    $tones = ['gold' => 'text-benya-gold', 'light' => 'text-benya-gold-light', 'pale' => 'text-benya-gold-pale'];
@endphp

<span {{ $attributes->class([
    'text-[12px] font-medium uppercase',
    $portal ? 'tracking-[0.2em]' : 'tracking-[0.3em]',
    $tones[$tone] ?? $tones['gold'],
]) }}>{{ $slot }}</span>
