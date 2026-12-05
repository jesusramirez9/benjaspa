<x-benya.card>
    <form wire:submit="submit" wire:confirm="¿Asignar este paquete y emitir el recibo?" class="flex flex-col gap-3.5">
        <span class="font-display text-[28px] text-benya-cocoa">Vender paquete</span>
        <x-benya.select wire:model="packageId" :options="$packages" :error="$errors->first('packageId')" aria-label="Paquete" />
        <x-benya.select label="Medio de pago" wire:model="paymentMethod" :options="$methods" :error="$errors->first('paymentMethod')" />
        <x-benya.button type="submit" variant="secondary" class="w-full" wire:loading.attr="disabled">Asignar paquete y emitir recibo</x-benya.button>
    </form>
</x-benya.card>
