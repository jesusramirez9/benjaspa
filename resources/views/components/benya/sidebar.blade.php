@props(['items' => [], 'roleLabel' => 'Club Benja', 'userName' => ''])

{{-- Escritorio: barra lateral fija de 250px · Móvil: barra superior con menú desplegable --}}
<aside x-data="{ open: false }" class="sticky top-0 z-30 bg-benya-cocoa text-[#f6e9e4] lg:h-screen">
    <div class="flex items-center justify-between px-5 py-4 lg:hidden">
        <x-benya.logo dark :sub="$roleLabel" size="text-[17px]" :href="route('home')" />
        <button type="button" x-on:click="open = !open" class="rounded-full border border-white/30 px-4 py-2 text-[13px] text-benya-on-dark" x-text="open ? 'Cerrar' : 'Menú'">Menú</button>
    </div>

    <div x-bind:class="open ? 'flex' : 'hidden'" class="hidden h-full flex-col gap-8 px-5 pb-6 lg:flex lg:px-5 lg:py-8">
        <x-benya.logo dark :sub="$roleLabel" size="text-[17px]" :href="route('home')" class="hidden px-3 lg:flex" />

        <nav class="flex flex-col gap-1">
            @foreach ($items as $item)
                <a href="{{ $item['href'] }}" wire:navigate @class([
                    'flex items-center justify-between rounded-[12px] px-3.5 py-3 text-[15px] transition-colors',
                    'bg-white/10 text-white hover:text-white' => $item['active'],
                    'text-benya-soft hover:bg-white/5 hover:text-white' => ! $item['active'],
                ])>
                    <span>
                        {{ $item['label'] }}
                        @isset($item['counter'])
                            <span x-data="{ c: {{ (int) $item['counter'] }} }" x-on:{{ $item['event'] ?? 'inquiries-changed' }}.window="c = $event.detail.count" x-show="c > 0">(<span x-text="c">{{ $item['counter'] }}</span>)</span>
                        @endisset
                    </span>
                </a>
            @endforeach
        </nav>

        <div class="mt-auto flex flex-col gap-3 px-3">
            <span class="text-[14px] text-white">{{ $userName }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="cursor-pointer rounded-full border border-white/30 bg-transparent px-4 py-2 text-[13px] text-benya-on-dark hover:bg-white/10">Cerrar sesión</button>
            </form>
        </div>
    </div>
</aside>
