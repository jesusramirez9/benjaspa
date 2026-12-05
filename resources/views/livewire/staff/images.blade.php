<div>
    <x-benya.page-title subtitle="Sube una foto nueva y se publica al instante. Recomendado: JPG horizontal o vertical de buena calidad.">
        Imágenes de la web
        <x-slot:actions>
            <a href="{{ route('home') }}" target="_blank" class="border-b border-benya-rose pb-0.5 text-[14px] font-medium">Ver landing</a>
        </x-slot:actions>
    </x-benya.page-title>

    <div class="grid grid-cols-[repeat(auto-fill,minmax(250px,1fr))] items-start gap-5">
        @foreach ($rows as $row)
            <div wire:key="img-{{ $row['slot'] }}" class="flex flex-col overflow-hidden rounded-[22px] border border-benya-line bg-white">
                <div class="relative aspect-[4/3] overflow-hidden bg-benya-blush-3">
                    <img src="{{ $row['src'] }}" alt="{{ $row['label'] }}" class="absolute inset-0 block size-full object-cover">
                    <div wire:loading.flex wire:target="uploads.{{ $row['slot'] }}" class="absolute inset-0 items-center justify-center bg-white/70 text-[13px] text-benya-cocoa">Subiendo…</div>
                </div>
                <div class="flex flex-col gap-3 px-5 pt-[18px] pb-5">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[16px] font-medium text-benya-cocoa">{{ $row['label'] }}</span>
                        <span class="text-[12px] text-benya-muted-3">{{ $row['custom'] ? 'Imagen personalizada' : 'Imagen original' }}</span>
                    </div>
                    @error('uploads.'.$row['slot'])<span class="text-[12px] text-benya-err">{{ $message }}</span>@enderror
                    <div class="flex items-center gap-2.5">
                        <label class="cursor-pointer rounded-full bg-benya-rose px-4 py-[9px] text-[13px] font-medium whitespace-nowrap text-white hover:bg-benya-rose-dark">
                            Cambiar imagen
                            <input type="file" accept="image/jpeg,image/png,image/webp" wire:model="uploads.{{ $row['slot'] }}" class="hidden">
                        </label>
                        @if ($row['custom'])
                            <button type="button" wire:click="restore('{{ $row['slot'] }}')" class="cursor-pointer border-0 bg-transparent text-[13px] text-benya-muted-3 underline">Restaurar</button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
