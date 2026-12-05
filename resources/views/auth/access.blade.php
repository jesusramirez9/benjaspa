<x-layouts::auth :title="$tab === 'login' ? 'Ingresar' : 'Crear cuenta'">
    <div class="flex gap-1.5 rounded-full bg-benya-blush p-[5px]">
        <a href="{{ route('login') }}" @class([
            'flex-1 rounded-full p-[11px] text-center text-[14px] font-medium text-benya-cocoa hover:text-benya-cocoa',
            'bg-white' => $tab === 'login',
        ])>Ingresar</a>
        <a href="{{ route('register') }}" @class([
            'flex-1 rounded-full p-[11px] text-center text-[14px] font-medium text-benya-cocoa hover:text-benya-cocoa',
            'bg-white' => $tab === 'register',
        ])>Crear cuenta</a>
    </div>

    @if ($tab === 'login')
        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-[22px]" x-data>
            @csrf
            <h2 class="m-0 font-display text-[40px] font-medium text-benya-cocoa">Bienvenida de nuevo</h2>

            <x-benya.input label="Correo" type="email" name="email" :value="old('email')" placeholder="tucorreo@ejemplo.com" surface="white" required autofocus autocomplete="email" x-ref="email" />
            <x-benya.input label="Contraseña" type="password" name="password" placeholder="••••••••" surface="white" required autocomplete="current-password" x-ref="password" />

            <div class="-mt-2 flex items-center justify-between gap-3 text-[13px] text-benya-muted-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="accent-benya-rose"> Recordarme
                </label>
                <a href="{{ route('password.request') }}" class="font-medium">¿Olvidaste tu contraseña?</a>
            </div>

            <x-benya.button type="submit" size="lg">Ingresar</x-benya.button>

            @include('auth._errors')

            @if (app()->isLocal())
                <div class="flex flex-col gap-2.5 border-t border-benya-line-2 pt-[18px]">
                    <span class="text-[12px] uppercase tracking-[0.15em] text-benya-gold">Accesos de demostración</span>
                    <div class="flex flex-wrap gap-2.5">
                        <button type="button" x-on:click="$refs.email.value = 'maria@correo.com'; $refs.password.value = 'benya123'; $root.submit()" class="cursor-pointer rounded-full border border-benya-input bg-white px-4 py-[9px] text-[13px] text-benya-body">Clienta · maria@correo.com</button>
                        <button type="button" x-on:click="$refs.email.value = 'spa@benyaspa.pe'; $refs.password.value = 'admin123'; $root.submit()" class="cursor-pointer rounded-full border border-benya-input bg-white px-4 py-[9px] text-[13px] text-benya-body">Personal del spa</button>
                    </div>
                </div>
            @endif
        </form>
    @else
        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-[22px]">
            @csrf
            <h2 class="m-0 font-display text-[40px] font-medium text-benya-cocoa">Únete a Club Benya</h2>

            <x-benya.input label="Nombre y apellido" name="name" :value="old('name')" surface="white" required autocomplete="name" />

            <div class="grid grid-cols-2 gap-3">
                <x-benya.input label="Correo" type="email" name="email" :value="old('email')" surface="white" required autocomplete="email" />
                <x-benya.input label="WhatsApp" type="tel" name="phone" :value="old('phone')" placeholder="9XX XXX XXX" surface="white" required inputmode="numeric" autocomplete="tel-national" />
            </div>

            <x-benya.input label="Contraseña" type="password" name="password" surface="white" required autocomplete="new-password" hint="Mínimo 8 caracteres." />

            <x-benya.input label="Código de referido (opcional)" name="referral_code" :value="old('referral_code', request('ref'))" placeholder="NOMBRE-XXX" surface="white" class="uppercase" />

            <x-benya.button type="submit" size="lg">Crear mi cuenta</x-benya.button>
            <span class="text-center text-[13px] text-benya-muted-2">Al registrarte recibes el cupón BENYA10 para tu primera cita.</span>

            @include('auth._errors')
        </form>
    @endif
</x-layouts::auth>
