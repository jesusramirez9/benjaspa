{{-- Cabecera simple para páginas interiores (legales). --}}
<header class="border-b border-benya-line-2 bg-benya-cream/90">
    <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-5 py-3.5 lg:px-6">
        <x-benya.logo :href="route('home')" />
        <a href="{{ route('home') }}" class="text-[14px] font-medium text-benya-rose">← Volver a la web</a>
    </div>
</header>
