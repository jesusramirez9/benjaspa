@php
    $h2 = 'm-0 mt-4 font-display text-[28px] font-medium leading-[1.15] text-benya-cocoa';
    $contact = $provider['email'] ?: null;
@endphp
<div class="min-h-screen bg-benya-cream">
    @include('partials.site-header')

    <main class="mx-auto flex max-w-[760px] flex-col gap-4 px-5 pt-12 pb-10 text-[15px] leading-[1.75] text-benya-muted sm:px-6 [&_li]:ml-5 [&_li]:list-disc [&_strong]:font-medium [&_strong]:text-benya-cocoa">
        <x-benya.eyebrow>Ley N.º 29733 · Protección de datos personales</x-benya.eyebrow>
        <h1 class="m-0 font-display text-[clamp(38px,5vw,54px)] font-medium leading-[1.05] text-benya-cocoa">Política de privacidad</h1>
        <p class="m-0 text-[13px] text-benya-muted-3">Última actualización: 8 de diciembre de 2026</p>

        <p class="m-0">
            En Benja Spa cuidamos tus datos personales tanto como cuidamos de ti. Esta política explica qué datos recogemos a través de
            esta web y de nuestro portal Club Benja, para qué los usamos y cómo puedes ejercer tus derechos, conforme a la Ley N.º 29733,
            Ley de Protección de Datos Personales, y su Reglamento.
        </p>

        <h2 class="{{ $h2 }}">1. Responsable del tratamiento</h2>
        <ul class="m-0 p-0">
            <li><strong>Titular:</strong> {{ $provider['name'] }}</li>
            @if ($provider['ruc'])<li><strong>RUC:</strong> {{ $provider['ruc'] }}</li>@endif
            @if ($provider['address'])<li><strong>Domicilio:</strong> {{ $provider['address'] }}</li>@endif
            @if ($contact)<li><strong>Correo de contacto:</strong> <a href="mailto:{{ $contact }}" class="text-benya-rose underline">{{ $contact }}</a></li>@endif
        </ul>

        <h2 class="{{ $h2 }}">2. Qué datos recogemos</h2>
        <ul class="m-0 p-0">
            <li><strong>Datos de contacto:</strong> nombre, número de WhatsApp o teléfono y correo electrónico, cuando nos escribes, reservas una cita o pides el cupón de bienvenida.</li>
            <li><strong>Datos de tu reserva o consulta:</strong> tratamiento de interés, fecha y hora, y el mensaje que nos envías.</li>
            <li><strong>Libro de Reclamaciones:</strong> tipo y número de documento de identidad, domicilio y el detalle de tu reclamo o queja.</li>
            <li><strong>Club Benja (si eres clienta):</strong> tus sesiones, paquetes, recibos, beneficios y, si lo autorizas, tus medidas corporales y fotos de seguimiento.</li>
        </ul>
        <p class="m-0">
            Las medidas corporales y fotos de seguimiento son <strong>datos sensibles relacionados con la salud</strong>. Solo los registramos con tu consentimiento
            expreso y los usamos únicamente para mostrarte tu progreso y personalizar tu tratamiento.
        </p>

        <h2 class="{{ $h2 }}">3. Para qué los usamos</h2>
        <ul class="m-0 p-0">
            <li>Responder tus consultas y confirmar, recordar o reprogramar tus citas, por WhatsApp, llamada o correo.</li>
            <li>Gestionar tus paquetes, recibos, sellos de fidelidad y beneficios de Club Benja.</li>
            <li>Atender y responder las hojas del Libro de Reclamaciones, como exige el Código de Protección y Defensa del Consumidor.</li>
            <li>Enviarte tu cupón de bienvenida y, solo si lo aceptas, promociones de Benja Spa. Puedes pedir que dejemos de enviarlas en cualquier momento.</li>
        </ul>
        <p class="m-0">No vendemos ni alquilamos tus datos a terceros.</p>

        <h2 class="{{ $h2 }}">4. Con quién los compartimos</h2>
        <p class="m-0">
            Solo con proveedores que nos ayudan a prestar el servicio y que tratan los datos por encargo nuestro: el servicio de alojamiento de la web,
            el servicio de envío de correos y WhatsApp (Meta) cuando nos escribes o te enviamos recordatorios por ese medio. Algunos de estos proveedores
            pueden almacenar información fuera del Perú (flujo transfronterizo), siempre con niveles adecuados de protección. También podremos entregar datos
            a autoridades cuando una ley o una orden judicial lo exija, por ejemplo al INDECOPI en relación con un reclamo.
        </p>

        <h2 class="{{ $h2 }}">5. Cuánto tiempo los conservamos</h2>
        <p class="m-0">
            Conservamos tus datos mientras seas clienta o mientras sean necesarios para la finalidad por la que nos los diste. Las hojas del Libro de Reclamaciones
            se conservan como mínimo dos (2) años, y los recibos durante el plazo que exige la normativa tributaria. Después los eliminamos o anonimizamos.
        </p>

        <h2 class="{{ $h2 }}">6. Cookies</h2>
        <p class="m-0">
            Usamos cookies técnicas necesarias para que la web funcione (mantener tu sesión iniciada y proteger los formularios) y una cookie para recordar
            que cerraste el aviso del cupón de bienvenida. El mapa de ubicación y las tipografías se cargan desde servicios de Google, que pueden usar sus propias cookies.
        </p>

        <h2 class="{{ $h2 }}">7. Tus derechos</h2>
        <p class="m-0">
            Puedes ejercer en cualquier momento tus derechos de <strong>acceso, rectificación, cancelación y oposición</strong> (derechos ARCO), así como revocar
            tu consentimiento,
            @if ($contact)
                escribiendo a <a href="mailto:{{ $contact }}" class="text-benya-rose underline">{{ $contact }}</a>
            @else
                escribiéndonos
            @endif
            o por WhatsApp al {{ \App\Support\Phone::format($whatsapp) }}, indicando tu nombre, una copia de tu documento de identidad y qué derecho deseas ejercer.
            Te responderemos dentro de los plazos establecidos por la ley.
        </p>
        <p class="m-0">
            Si consideras que no atendimos tu solicitud correctamente, puedes presentar una reclamación ante la Autoridad Nacional de Protección de Datos Personales
            del Ministerio de Justicia y Derechos Humanos.
        </p>

        <h2 class="{{ $h2 }}">8. Seguridad</h2>
        <p class="m-0">
            Aplicamos medidas técnicas y organizativas para proteger tus datos: conexión cifrada, contraseñas almacenadas de forma irreversible, acceso al panel solo
            para el personal autorizado y copias de seguridad.
        </p>

        <h2 class="{{ $h2 }}">9. Cambios en esta política</h2>
        <p class="m-0">Si actualizamos esta política, publicaremos la nueva versión en esta misma página con su fecha de actualización.</p>
    </main>

    @include('partials.site-footer')
</div>
