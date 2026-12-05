<x-layouts::auth title="Nueva contraseña">
    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-[22px]">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <h2 class="m-0 font-display text-[40px] font-medium leading-[1.05] text-benya-cocoa">Crea tu nueva contraseña</h2>

        <x-benya.input label="Correo" type="email" name="email" :value="old('email', $request->email)" surface="white" required />
        <x-benya.input label="Nueva contraseña" type="password" name="password" surface="white" required autocomplete="new-password" hint="Mínimo 8 caracteres." />
        <x-benya.input label="Repite la contraseña" type="password" name="password_confirmation" surface="white" required autocomplete="new-password" />

        <x-benya.button type="submit" size="lg">Guardar contraseña</x-benya.button>

        @include('auth._errors')
    </form>
</x-layouts::auth>
