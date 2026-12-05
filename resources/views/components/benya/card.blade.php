@props(['padding' => 'p-7', 'tone' => 'white'])

@php
    $tones = [
        'white' => 'bg-white border border-benya-line',
        'rose' => 'bg-benya-rose text-white',
        'cocoa' => 'bg-benya-cocoa text-[#f6e9e4]',
        'blush' => 'bg-benya-blush',
    ];
@endphp

<div {{ $attributes->class(['rounded-[22px]', $padding, $tones[$tone] ?? $tones['white']]) }}>
    {{ $slot }}
</div>
