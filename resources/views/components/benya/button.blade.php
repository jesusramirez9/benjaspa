@props(['variant' => 'primary', 'href' => null, 'size' => 'md', 'type' => 'button'])

@php
    $sizes = [
        'sm' => 'px-4 py-2 text-[13px]',
        'md' => 'px-6 py-[13px] text-[14px]',
        'lg' => 'px-7 py-[15px] text-[15px]',
    ];
    $variants = [
        'primary' => 'bg-benya-rose text-white hover:bg-benya-rose-dark hover:text-white',
        'secondary' => 'border border-benya-rose text-benya-rose hover:bg-[#f3e1dc] hover:text-benya-rose',
        'gold' => 'bg-benya-gold-light text-benya-cocoa hover:bg-[#f0d7aa] hover:text-benya-cocoa',
        'white' => 'bg-white text-benya-rose-dark hover:bg-[#fbeeea] hover:text-benya-rose-dark',
        'outline' => 'border border-benya-input bg-white text-benya-cocoa hover:bg-benya-blush-2 hover:text-benya-cocoa',
        'whatsapp' => 'bg-benya-whatsapp text-white hover:bg-benya-whatsapp-dark hover:text-white',
        'link' => '!p-0 !rounded-none border-b border-benya-rose text-benya-rose pb-0.5 hover:text-benya-rose-dark',
    ];
    $classes = 'inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-full font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-60 '
        .($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
