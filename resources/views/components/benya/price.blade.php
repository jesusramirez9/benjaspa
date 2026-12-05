@props(['amount', 'size' => 'text-[40px]', 'tone' => 'rose'])

@php
    $tones = ['rose' => 'text-benya-rose', 'gold' => 'text-benya-gold-light', 'pale' => 'text-benya-gold-pale', 'white' => 'text-white'];
@endphp

<span {{ $attributes->class(['whitespace-nowrap font-display font-semibold leading-none', $size, $tones[$tone] ?? $tones['rose']]) }}>{{ \App\Support\Fmt::money($amount) }}</span>
