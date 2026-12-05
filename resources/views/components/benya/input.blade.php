@props(['label' => null, 'type' => 'text', 'error' => null, 'hint' => null, 'surface' => 'cream', 'prefix' => null])

@php
    $field = 'w-full min-w-0 rounded-[12px] border border-benya-input px-[14px] py-3 font-sans text-[15px] text-benya-cocoa outline-none transition focus:border-benya-rose focus:ring-2 focus:ring-benya-rose/15 '
        .($surface === 'white' ? 'bg-white' : 'bg-benya-cream');
@endphp

<label class="flex min-w-0 flex-col gap-1.5 text-[13px] text-benya-muted-2">
    @if ($label)
        <span>{{ $label }}</span>
    @endif

    @if ($type === 'textarea')
        <textarea {{ $attributes->merge(['rows' => 4])->class([$field, 'resize-y']) }}></textarea>
    @elseif ($prefix)
        <span class="flex items-center gap-2 rounded-[12px] border border-benya-input px-[14px] {{ $surface === 'white' ? 'bg-white' : 'bg-benya-cream' }}">
            <span class="text-[15px] text-benya-muted-2">{{ $prefix }}</span>
            <input type="{{ $type }}" {{ $attributes->class('w-full min-w-0 border-0 bg-transparent py-3 font-sans text-[16px] text-benya-cocoa outline-none') }}>
        </span>
    @else
        <input type="{{ $type }}" {{ $attributes->class($field) }}>
    @endif

    @if ($hint)
        <span class="text-[12px] text-benya-muted-3">{{ $hint }}</span>
    @endif

    @if ($error)
        <span class="text-[12px] text-benya-err">{{ $error }}</span>
    @endif
</label>
