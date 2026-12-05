<?php

use App\Enums\PaymentMethod;
use App\Models\Receipt;
use App\Services\LoyaltyService;
use App\Services\ReceiptNumberGenerator;

beforeEach(fn () => seedCatalog());

it('numera los recibos de forma correlativa', function () {
    $client = client();
    $generator = app(ReceiptNumberGenerator::class);

    $a = $generator->issue($client, 'Facial Glow', 129, PaymentMethod::Yape);
    $b = $generator->issue($client, 'Facial Glow', 129, PaymentMethod::Yape);
    $c = $generator->issue($client, 'Facial Glow', 129, PaymentMethod::Yape);

    expect([$a->number, $b->number, $c->number])->toBe(['B001-0001', 'B001-0002', 'B001-0003']);
});

it('continúa desde el último correlativo existente', function () {
    $client = client();
    Receipt::query()->create([
        'user_id' => $client->id, 'series' => 'B001', 'sequence' => 139, 'number' => 'B001-0139',
        'concept' => 'Anterior', 'amount' => 10, 'payment_method' => PaymentMethod::Cash, 'issued_at' => today(),
    ]);

    expect(app(ReceiptNumberGenerator::class)->issue($client, 'Nuevo', 10, PaymentMethod::Cash)->number)->toBe('B001-0140');
});

it('usa la serie configurada con su propio correlativo', function () {
    $client = client();
    app(ReceiptNumberGenerator::class)->issue($client, 'Serie 1', 10, PaymentMethod::Cash);

    config(['benya.receipt_series' => 'B002']);
    $receipt = app(ReceiptNumberGenerator::class)->issue($client, 'Serie 2', 10, PaymentMethod::Cash);

    expect($receipt->number)->toBe('B002-0001')->and($receipt->series)->toBe('B002');
});

it('registra sesiones y ventas con números consecutivos', function () {
    $client = client();
    $loyalty = app(LoyaltyService::class);

    $loyalty->sellPackage($client, service('pack1'));
    $loyalty->registerSession($client, service('facial'), ['amount' => 129, 'payment_method' => 'yape']);

    expect(Receipt::query()->orderBy('sequence')->pluck('number')->all())->toBe(['B001-0001', 'B001-0002']);
});
