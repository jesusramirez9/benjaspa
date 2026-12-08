@php($provider = \App\Support\Legal::provider())
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;padding:24px;background:#fbf4f1;">
    <div style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:16px;padding:28px;">
        <p style="margin:0 0 4px;font-family:Arial,Helvetica,sans-serif;font-size:13px;letter-spacing:.28em;color:#3e231e;">BENJA SPA</p>
        <h1 style="margin:0 0 12px;font-family:Georgia,serif;font-weight:normal;font-size:26px;color:#3e231e;">Respuesta a tu {{ mb_strtolower($complaint->type->label()) }}</h1>
        <p style="margin:0 0 16px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#5c4540;">
            Hola {{ \Illuminate\Support\Str::before($complaint->name, ' ') }}, esta es nuestra respuesta a tu hoja de reclamación
            <strong>{{ $complaint->code }}</strong>:
        </p>
        <p style="margin:0 0 20px;padding:16px 18px;border-radius:12px;background:#fbf4f1;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;color:#3e231e;white-space:pre-line;">{{ $complaint->response }}</p>
        @include('complaints._sheet')
    </div>
</body>
</html>
