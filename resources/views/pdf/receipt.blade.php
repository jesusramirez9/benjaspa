@use('App\Support\Fmt')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Recibo {{ $receipt->number }} — Benya Spa</title>
    <style>
        @page { margin: 36px 40px; }
        body { font-family: DejaVu Sans, sans-serif; color: #4a2b25; font-size: 12px; }
        .head { width: 100%; margin-bottom: 18px; }
        .brand { font-size: 17px; letter-spacing: 4px; color: #3e231e; }
        .sub { font-size: 8px; letter-spacing: 2px; color: #a24f59; text-transform: uppercase; margin-top: 4px; }
        .num { text-align: right; font-family: DejaVu Sans Mono, monospace; color: #7d5c55; font-size: 12px; vertical-align: top; }
        .box { border-top: 1px dashed #e6d0ca; border-bottom: 1px dashed #e6d0ca; padding: 12px 0; }
        .row { width: 100%; }
        .row td { padding: 5px 0; color: #5a3a34; }
        .row td.v { text-align: right; color: #3e231e; }
        .total { width: 100%; margin-top: 16px; }
        .total td { color: #7d5c55; }
        .total .amount { text-align: right; font-size: 26px; color: #a24f59; font-weight: bold; }
        .foot { margin-top: 30px; font-size: 9px; color: #8a6a63; text-align: center; }
    </style>
</head>
<body>
    <table class="head">
        <tr>
            <td><div class="brand">BENYA SPA</div><div class="sub">Estética, belleza y salud</div></td>
            <td class="num">{{ $receipt->number }}</td>
        </tr>
    </table>

    <div class="box">
        <table class="row">
            <tr><td>Clienta</td><td class="v">{{ $receipt->user->name }}</td></tr>
            <tr><td>Fecha</td><td class="v">{{ Fmt::dateFull($receipt->issued_at) }}</td></tr>
            <tr><td>Concepto</td><td class="v">{{ $receipt->concept }}</td></tr>
            <tr><td>Medio de pago</td><td class="v">{{ $receipt->payment_method->label() }}</td></tr>
        </table>
    </div>

    <table class="total">
        <tr><td>Total</td><td class="amount">{{ Fmt::money($receipt->amount) }}</td></tr>
    </table>

    <div class="foot">#BenyaSpaPiensaEnTi · Gracias por tu preferencia</div>
</body>
</html>
