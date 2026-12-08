@props(['error' => null, 'tone' => 'default'])

{{-- Casilla de consentimiento (Ley 29733). Pasa wire:model="accepts_privacy". --}}
<label class="flex cursor-pointer items-start gap-2.5 text-left text-[13px] leading-[1.5] {{ $tone === 'dark' ? 'text-benya-on-dark' : 'text-benya-muted-2' }}">
    <input type="checkbox" {{ $attributes->class('mt-[3px] size-4 shrink-0 cursor-pointer accent-benya-rose') }}>
    <span>
        {{ $slot->isEmpty() ? 'He leído y acepto la' : $slot }}
        <a href="{{ route('privacy') }}" target="_blank" class="font-medium text-benya-rose underline underline-offset-2 hover:text-benya-rose-dark">Política de privacidad</a>
        y autorizo el tratamiento de mis datos para atender mi solicitud.
    </span>
</label>
@if ($error)
    <span class="-mt-1.5 text-[12px] text-benya-err">{{ $error }}</span>
@endif
