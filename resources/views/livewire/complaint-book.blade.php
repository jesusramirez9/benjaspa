<div class="min-h-screen bg-benya-cream">
    @include('partials.site-header')

    <main class="mx-auto flex max-w-[860px] flex-col gap-8 px-5 pt-12 pb-10 sm:px-6">
        <div class="flex flex-col gap-3">
            <x-benya.eyebrow>Hoja de reclamación virtual</x-benya.eyebrow>
            <h1 class="m-0 font-display text-[clamp(38px,5vw,54px)] font-medium leading-[1.05] text-benya-cocoa">Libro de Reclamaciones</h1>
            <p class="m-0 max-w-[620px] text-[15px] leading-[1.65] text-benya-muted">
                Conforme al Código de Protección y Defensa del Consumidor (Ley N.º 29571), ponemos a tu disposición nuestro Libro de Reclamaciones virtual.
                Al enviarlo recibirás la constancia en tu correo.
            </p>
        </div>

        <div class="grid gap-x-8 gap-y-2 rounded-[22px] border border-benya-line bg-white px-7 py-5 text-[14px] text-benya-cocoa sm:grid-cols-[auto_1fr]">
            <span class="text-benya-muted-2">Proveedor</span><span>{{ $provider['name'] }}</span>
            @if ($provider['ruc'])<span class="text-benya-muted-2">RUC</span><span>{{ $provider['ruc'] }}</span>@endif
            @if ($provider['address'])<span class="text-benya-muted-2">Dirección</span><span>{{ $provider['address'] }}</span>@endif
            <span class="text-benya-muted-2">Fecha</span><span>{{ now()->format('d/m/Y') }}</span>
        </div>

        @if ($complaint)
            <div class="flex flex-col gap-5 rounded-[28px] border border-benya-line bg-white p-8 print:border-0 print:p-0">
                <div class="flex flex-col gap-2">
                    <span class="text-[12px] font-medium uppercase tracking-[0.2em] text-benya-gold">{{ $complaint->type->label() }} registrado</span>
                    <span class="font-display text-[34px] leading-[1.1] text-benya-cocoa">Tu hoja de reclamación es la N.º {{ $complaint->code }}</span>
                    <p class="m-0 text-[15px] leading-[1.6] text-benya-muted">
                        Enviamos la constancia a <strong class="font-medium text-benya-cocoa">{{ $complaint->email }}</strong>.
                        Te responderemos a más tardar el <strong class="font-medium text-benya-cocoa">{{ $complaint->dueDate()->format('d/m/Y') }}</strong>.
                    </p>
                </div>
                <div class="overflow-x-auto">@include('complaints._sheet')</div>
                <div class="flex flex-wrap gap-3 print:hidden">
                    <x-benya.button variant="secondary" x-on:click="window.print()">Imprimir o guardar en PDF</x-benya.button>
                    <x-benya.button :href="route('home')" variant="outline" class="!font-normal">Volver a la web</x-benya.button>
                </div>
            </div>
        @else
            <form wire:submit="submit" class="flex flex-col gap-6">
                <fieldset class="m-0 flex flex-col gap-3.5 rounded-[28px] border border-benya-line bg-white p-7 sm:p-8">
                    <legend class="float-left mb-1 w-full font-display text-[24px] text-benya-cocoa">1. Identificación del consumidor</legend>
                    <x-benya.input label="Nombre completo" wire:model="name" autocomplete="name" :error="$errors->first('name')" />
                    <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.4fr)]">
                        <x-benya.select label="Tipo de documento" wire:model="document_type" :options="$documentTypes" :error="$errors->first('document_type')" />
                        <x-benya.input label="Número de documento" wire:model="document_number" :error="$errors->first('document_number')" />
                    </div>
                    <x-benya.input label="Domicilio" wire:model="address" autocomplete="street-address" :error="$errors->first('address')" />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-benya.input label="Teléfono (opcional)" type="tel" wire:model="phone" placeholder="9XX XXX XXX" :error="$errors->first('phone')" />
                        <x-benya.input label="Correo electrónico" type="email" wire:model="email" autocomplete="email" :error="$errors->first('email')" />
                    </div>
                    <label class="flex cursor-pointer items-center gap-2.5 text-[14px] text-benya-cocoa">
                        <input type="checkbox" wire:model.live="is_minor" class="size-4 cursor-pointer accent-benya-rose">
                        Soy menor de edad
                    </label>
                    @if ($is_minor)
                        <x-benya.input label="Nombre del padre, madre o apoderado" wire:model="guardian_name" :error="$errors->first('guardian_name')" />
                    @endif
                </fieldset>

                <fieldset class="m-0 flex flex-col gap-3.5 rounded-[28px] border border-benya-line bg-white p-7 sm:p-8">
                    <legend class="float-left mb-1 w-full font-display text-[24px] text-benya-cocoa">2. Identificación del bien contratado</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-benya.select label="Tipo" wire:model="item_type" :options="$itemTypes" :error="$errors->first('item_type')" />
                        <x-benya.input label="Monto reclamado en S/ (opcional)" type="number" step="0.01" min="0" wire:model="amount" :error="$errors->first('amount')" />
                    </div>
                    <x-benya.input label="Descripción del servicio o producto" wire:model="item_description" placeholder="Ej.: Pack Reductor 02, sesión del 05/12" :error="$errors->first('item_description')" />
                </fieldset>

                <fieldset class="m-0 flex flex-col gap-3.5 rounded-[28px] border border-benya-line bg-white p-7 sm:p-8">
                    <legend class="float-left mb-1 w-full font-display text-[24px] text-benya-cocoa">3. Detalle de la reclamación y pedido</legend>
                    <div class="grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Tipo de reclamación">
                        @foreach (\App\Enums\ComplaintType::cases() as $option)
                            <label @class([
                                'flex cursor-pointer flex-col gap-1 rounded-[16px] border p-4 transition-colors',
                                'border-benya-rose bg-benya-blush-2' => $type === $option->value,
                                'border-benya-input bg-benya-cream' => $type !== $option->value,
                            ])>
                                <span class="flex items-center gap-2 text-[15px] font-medium text-benya-cocoa">
                                    <input type="radio" wire:model.live="type" value="{{ $option->value }}" class="accent-benya-rose">
                                    {{ $option->label() }}
                                </span>
                                <span class="text-[13px] leading-[1.45] text-benya-muted-2">{{ $option->description() }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('type')<span class="text-[12px] text-benya-err">{{ $message }}</span>@enderror
                    <x-benya.input label="Detalle" type="textarea" rows="5" wire:model="detail" placeholder="Cuéntanos qué pasó" :error="$errors->first('detail')" />
                    <x-benya.input label="Pedido" type="textarea" rows="3" wire:model="request" placeholder="¿Qué solución esperas?" :error="$errors->first('request')" />
                </fieldset>

                <div class="flex flex-col gap-4 px-1">
                    <x-benya.consent wire:model="accepts_privacy" :error="$errors->first('accepts_privacy')" />
                    <p class="m-0 text-[12px] leading-[1.6] text-benya-muted-3">
                        La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para interponer una denuncia ante el INDECOPI.
                        El proveedor deberá dar respuesta al reclamo en un plazo no mayor a {{ config('benya.complaint_response_days') }} días hábiles.
                    </p>
                    <x-benya.button type="submit" size="lg" class="self-start" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">Enviar hoja de reclamación</span>
                        <span wire:loading wire:target="submit">Enviando…</span>
                    </x-benya.button>
                </div>
            </form>
        @endif
    </main>

    <div class="print:hidden">@include('partials.site-footer')</div>
</div>
