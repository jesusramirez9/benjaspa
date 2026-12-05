@props(['dark' => false, 'sub' => 'Estética, belleza y salud', 'size' => 'text-[20px]', 'href' => null])

@php($tag = $href ? 'a' : 'div')
<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['flex flex-col leading-none', $dark ? 'text-white hover:text-white' : 'text-benya-ink hover:text-benya-ink']) }}>
    <span class="{{ $size }} font-normal tracking-[0.28em]">BENYA SPA</span>
    <span class="mt-[5px] text-[10px] uppercase tracking-[0.22em] {{ $dark ? 'text-benya-gold-light' : 'text-benya-rose' }}">{{ $sub }}</span>
</{{ $tag }}>
