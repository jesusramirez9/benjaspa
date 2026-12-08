{{-- Hoja de reclamación en tabla simple: se usa en el correo y en la vista imprimible. --}}
@php
    $row = 'padding:8px 12px;border-bottom:1px solid #efe2dd;vertical-align:top;font-size:14px;';
    $th = $row.'width:38%;color:#8a6f69;font-weight:normal;text-align:left;';
    $head = 'padding:14px 12px 6px;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#a07a3c;text-align:left;';
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;color:#3e231e;font-family:Arial,Helvetica,sans-serif;">
    <tr><th colspan="2" style="{{ $head }}">Proveedor</th></tr>
    <tr><th style="{{ $th }}">Razón social</th><td style="{{ $row }}">{{ $provider['name'] }}</td></tr>
    @if ($provider['ruc'])<tr><th style="{{ $th }}">RUC</th><td style="{{ $row }}">{{ $provider['ruc'] }}</td></tr>@endif
    @if ($provider['address'])<tr><th style="{{ $th }}">Dirección</th><td style="{{ $row }}">{{ $provider['address'] }}</td></tr>@endif

    <tr><th colspan="2" style="{{ $head }}">Hoja de reclamación</th></tr>
    <tr><th style="{{ $th }}">N.º</th><td style="{{ $row }}"><strong>{{ $complaint->code }}</strong></td></tr>
    <tr><th style="{{ $th }}">Fecha</th><td style="{{ $row }}">{{ $complaint->created_at->format('d/m/Y H:i') }}</td></tr>

    <tr><th colspan="2" style="{{ $head }}">1. Identificación del consumidor reclamante</th></tr>
    <tr><th style="{{ $th }}">Nombre</th><td style="{{ $row }}">{{ $complaint->name }}</td></tr>
    <tr><th style="{{ $th }}">Documento</th><td style="{{ $row }}">{{ $complaint->documentLabel() }}</td></tr>
    <tr><th style="{{ $th }}">Domicilio</th><td style="{{ $row }}">{{ $complaint->address }}</td></tr>
    @if ($complaint->phone)<tr><th style="{{ $th }}">Teléfono</th><td style="{{ $row }}">{{ \App\Support\Phone::format($complaint->phone) }}</td></tr>@endif
    <tr><th style="{{ $th }}">Correo</th><td style="{{ $row }}">{{ $complaint->email }}</td></tr>
    @if ($complaint->is_minor)<tr><th style="{{ $th }}">Padre, madre o apoderado</th><td style="{{ $row }}">{{ $complaint->guardian_name }}</td></tr>@endif

    <tr><th colspan="2" style="{{ $head }}">2. Identificación del bien contratado</th></tr>
    <tr><th style="{{ $th }}">Tipo</th><td style="{{ $row }}">{{ $complaint->itemTypeLabel() }}</td></tr>
    @if ($complaint->amount !== null)<tr><th style="{{ $th }}">Monto reclamado</th><td style="{{ $row }}">S/ {{ number_format((float) $complaint->amount, 2) }}</td></tr>@endif
    <tr><th style="{{ $th }}">Descripción</th><td style="{{ $row }}">{{ $complaint->item_description }}</td></tr>

    <tr><th colspan="2" style="{{ $head }}">3. Detalle de la reclamación y pedido del consumidor</th></tr>
    <tr><th style="{{ $th }}">Tipo</th><td style="{{ $row }}">{{ $complaint->type->label() }}</td></tr>
    <tr><th style="{{ $th }}">Detalle</th><td style="{{ $row }}white-space:pre-line;">{{ $complaint->detail }}</td></tr>
    <tr><th style="{{ $th }}">Pedido</th><td style="{{ $row }}white-space:pre-line;">{{ $complaint->request }}</td></tr>

    @if ($complaint->response)
        <tr><th colspan="2" style="{{ $head }}">4. Observaciones y acciones adoptadas por el proveedor</th></tr>
        <tr><th style="{{ $th }}">Fecha de respuesta</th><td style="{{ $row }}">{{ $complaint->responded_at?->format('d/m/Y') }}</td></tr>
        <tr><th style="{{ $th }}">Respuesta</th><td style="{{ $row }}white-space:pre-line;">{{ $complaint->response }}</td></tr>
    @endif
</table>

<p style="margin:18px 0 0;font-size:12px;line-height:1.6;color:#8a6f69;font-family:Arial,Helvetica,sans-serif;">
    <strong>Reclamo:</strong> {{ \App\Enums\ComplaintType::Claim->description() }}<br>
    <strong>Queja:</strong> {{ \App\Enums\ComplaintType::Complaint->description() }}<br>
    La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para interponer una denuncia ante el INDECOPI.
    El proveedor deberá dar respuesta al reclamo en un plazo no mayor a {{ config('benya.complaint_response_days') }} días hábiles.
</p>
