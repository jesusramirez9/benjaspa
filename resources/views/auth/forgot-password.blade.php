<x-layouts::auth title="Recuperar contraseña">
    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-[22px]">
        @csrf
        <h2 class="m-0 font-display text-[40px] font-medium leading-[1.05] text-benya-cocoa">Recupera tu contraseña</h2>
        <p class="m-0 text-[15px] leading-[1.6] text-benya-muted">Escribe el correo de tu cuenta y te enviaremos un enlace para crear una nueva contraseña.</p>

        <x-benya.input label="Correo" type="email" name="email" :value="old('email')" placeholder="tucorreo@ejemplo.com" surface="white" required autofocus />

        <x-benya.button type="submit" size="lg">Enviar enlace</x-benya.button>

        @include('auth._errors')

        <a href="{{ route('login') }}" class="text-center text-[14px] font-medium">Volver a ingresar</a>
    </form>
</x-layouts::auth>
