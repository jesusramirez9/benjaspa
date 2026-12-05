@props(['eyebrow' => null, 'subtitle' => null])

<div {{ $attributes->class('mb-7 flex flex-wrap items-end justify-between gap-4') }}>
    <div class="flex flex-col gap-1.5">
        @if ($eyebrow)
            <x-benya.eyebrow portal>{{ $eyebrow }}</x-benya.eyebrow>
        @endif
        <h1 class="m-0 font-display text-[40px] font-medium leading-[1.05] text-benya-cocoa md:text-[48px]">{{ $slot }}</h1>
        @if ($subtitle)
            <span class="text-[15px] text-benya-muted">{{ $subtitle }}</span>
        @endif
    </div>
    {{ $actions ?? '' }}
</div>
