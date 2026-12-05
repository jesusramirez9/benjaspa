<x-benya.card>
    <form wire:submit="submit" class="flex flex-col gap-3.5">
        <span class="font-display text-[28px] text-benya-cocoa">Registrar sesión</span>
        <x-benya.select label="Tratamiento" wire:model="serviceId" :options="$options" :error="$errors->first('serviceId')" />
        <div class="grid grid-cols-3 gap-2.5">
            <x-benya.input label="Cintura cm" type="number" step="0.1" wire:model="waist" :error="$errors->first('waist')" />
            <x-benya.input label="Abdomen cm" type="number" step="0.1" wire:model="abdomen" :error="$errors->first('abdomen')" />
            <x-benya.input label="Peso kg" type="number" step="0.1" wire:model="weight" :error="$errors->first('weight')" />
        </div>
        @unless ($isGift)
            <div class="grid grid-cols-2 gap-2.5">
                <x-benya.input label="Monto cobrado S/" type="number" step="0.1" min="0" wire:model="amount" placeholder="0 si es del paquete" :error="$errors->first('amount')" />
                <x-benya.select label="Medio de pago" wire:model="paymentMethod" :options="$methods" :error="$errors->first('paymentMethod')" />
            </div>
        @endunless
        <x-benya.button type="submit" size="lg" class="w-full" wire:loading.attr="disabled">{{ $isGift ? 'Canjear sesión de regalo' : 'Registrar sesión y sellar' }}</x-benya.button>
    </form>
</x-benya.card>
