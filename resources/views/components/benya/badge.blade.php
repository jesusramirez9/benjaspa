@props(['tone' => 'warn'])

@php
    $tones = [
        'ok' => 'bg-benya-ok-bg text-benya-ok',
        'warn' => 'bg-benya-warn-bg text-benya-warn',
        'err' => 'bg-benya-err-bg text-benya-err',
        'muted' => 'bg-[#f1ebe9] text-benya-muted-3',
        'rose' => 'bg-benya-rose text-white',
        'glass' => 'bg-white/15 text-white',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center whitespace-nowrap rounded-full px-3 py-[5px] text-[12px]', $tones[$tone] ?? $tones['warn']]) }}>{{ $slot }}</span>
