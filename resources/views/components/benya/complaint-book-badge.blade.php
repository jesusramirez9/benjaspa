{{-- Enlace al Libro de Reclamaciones virtual (obligatorio en el pie de la web). --}}
<a href="{{ route('complaints.create') }}" {{ $attributes->class('inline-flex items-center gap-2.5 rounded-[10px] border border-benya-line bg-white px-3 py-2 text-benya-cocoa transition-colors hover:border-benya-rose hover:text-benya-cocoa') }}>
    <svg viewBox="0 0 40 32" class="h-7 w-9 shrink-0 text-benya-rose" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6C15.5 3 9.5 2.5 3 4v23c6.5-1.5 12.5-1 17 2 4.5-3 10.5-3.5 17-2V4c-6.5-1.5-12.5-1-17 2Z"/>
        <path d="M20 6v23"/>
        <path d="M8 10.5c3-.6 5.8-.4 8 .7M8 15.5c3-.6 5.8-.4 8 .7M24 11.2c2.2-1.1 5-1.3 8-.7M24 16.2c2.2-1.1 5-1.3 8-.7" stroke-linecap="round"/>
    </svg>
    <span class="flex flex-col leading-tight">
        <span class="text-[13px] font-medium">Libro de Reclamaciones</span>
        <span class="text-[11px] text-benya-muted-3">Hoja virtual</span>
    </span>
</a>
