@props(['label' => null, 'options' => [], 'error' => null, 'surface' => 'cream'])

<label class="flex min-w-0 flex-col gap-1.5 text-[13px] text-benya-muted-2">
    @if ($label)
        <span>{{ $label }}</span>
    @endif

    <select {{ $attributes->class([
        'w-full min-w-0 rounded-[12px] border border-benya-input px-[14px] py-[13px] font-sans text-[15px] text-benya-cocoa outline-none focus:border-benya-rose focus:ring-2 focus:ring-benya-rose/15',
        $surface === 'white' ? 'bg-white' : 'bg-benya-cream',
    ]) }}>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}">{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if ($error)
        <span class="text-[12px] text-benya-err">{{ $error }}</span>
    @endif
</label>
