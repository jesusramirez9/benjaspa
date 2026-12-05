<?php

use App\Enums\AppointmentStatus;
use App\Enums\PaymentMethod;
use App\Models\Appointment;
use App\Models\ClientPackage;
use App\Models\Measurement;
use App\Models\Receipt;
use App\Services\LoyaltyService;

beforeEach(fn () => seedCatalog());

it('suma un sello por cada sesión registrada', function () {
    $client = client(['stamps' => 3]);

    $session = app(LoyaltyService::class)->registerSession($client, service('facial'), ['amount' => 129, 'payment_method' => 'yape']);

    expect($client->profile->fresh()->stamps)->toBe(4)
        ->and($session->is_free)->toBeFalse();
});

it('no supera los 9 sellos', function () {
    $client = client(['stamps' => 8]);

    app(LoyaltyService::class)->registerSession($client, service('facial'));

    expect($client->profile->fresh()->stamps)->toBe(9);
});

it('canjea la sesión de regalo al tener 9 sellos', function () {
    $client = client(['stamps' => 9]);
    $lipo = service('lipo');
    $package = ClientPackage::factory()->for($client)->for($lipo)->create(['total_sessions' => 10, 'used_sessions' => 4]);

    $session = app(LoyaltyService::class)->registerSession($client, $lipo, ['amount' => 50, 'payment_method' => 'cash']);

    $receipt = Receipt::query()->where('user_id', $client->id)->sole();

    expect($session->is_free)->toBeTrue()
        ->and($client->profile->fresh()->stamps)->toBe(0)
        ->and($package->fresh()->used_sessions)->toBe(4)
        ->and((float) $receipt->amount)->toBe(0.0)
        ->and($receipt->payment_method)->toBe(PaymentMethod::Club)
        ->and($receipt->concept)->toBe('Liporeductor Intensivo · Sesión de regalo Club Benya');
});

it('descuenta una sesión del paquete activo del tratamiento', function () {
    $client = client(['stamps' => 0]);
    $lipo = service('lipo');
    $done = ClientPackage::factory()->for($client)->for($lipo)->create(['total_sessions' => 10, 'used_sessions' => 10, 'purchased_at' => today()->subMonths(3)]);
    $active = ClientPackage::factory()->for($client)->for($lipo)->create(['total_sessions' => 10, 'used_sessions' => 6, 'purchased_at' => today()->subWeek()]);
    $other = ClientPackage::factory()->for($client)->for(service('pack3'))->create(['total_sessions' => 7, 'used_sessions' => 2]);

    $session = app(LoyaltyService::class)->registerSession($client, $lipo, ['amount' => 0, 'payment_method' => 'package']);

    expect($active->fresh()->used_sessions)->toBe(7)
        ->and($done->fresh()->used_sessions)->toBe(10)
        ->and($other->fresh()->used_sessions)->toBe(2)
        ->and($session->client_package_id)->toBe($active->id)
        ->and(Receipt::query()->count())->toBe(0);
});

it('emite recibo solo cuando hay monto cobrado', function () {
    $client = client();

    app(LoyaltyService::class)->registerSession($client, service('facial'), ['amount' => 129, 'payment_method' => 'plin']);

    $receipt = Receipt::query()->sole();
    expect($receipt->concept)->toBe('Facial Glow · sesión')
        ->and($receipt->payment_method)->toBe(PaymentMethod::Plin)
        ->and((float) $receipt->amount)->toBe(129.0);
});

it('registra "Incluido en paquete" con monto como efectivo', function () {
    app(LoyaltyService::class)->registerSession(client(), service('facial'), ['amount' => 20, 'payment_method' => 'package']);

    expect(Receipt::query()->sole()->payment_method)->toBe(PaymentMethod::Cash);
});

it('guarda medidas heredando las vacías de la última', function () {
    $client = client();
    Measurement::query()->create(['user_id' => $client->id, 'waist' => 82, 'abdomen' => 94, 'weight' => 68.5, 'measured_at' => today()->subWeek()]);

    app(LoyaltyService::class)->registerSession($client, service('lipo'), ['waist' => '80.5', 'abdomen' => '', 'weight' => null]);

    $last = Measurement::query()->latest('id')->first();
    expect((float) $last->waist)->toBe(80.5)
        ->and((float) $last->abdomen)->toBe(94.0)
        ->and((float) $last->weight)->toBe(68.5)
        ->and($last->treatment_session_id)->not->toBeNull();
});

it('no crea medidas si no se ingresó ninguna', function () {
    app(LoyaltyService::class)->registerSession(client(), service('lipo'));

    expect(Measurement::query()->count())->toBe(0);
});

it('marca como realizada la cita del día de ese servicio', function () {
    $client = client();
    $lipo = service('lipo');
    $today = Appointment::factory()->for($client)->for($lipo)->confirmed()->create(['date' => today()]);
    $later = Appointment::factory()->for($client)->for($lipo)->confirmed()->create(['date' => today()->addDays(3)]);

    app(LoyaltyService::class)->registerSession($client, $lipo);

    expect($today->fresh()->status)->toBe(AppointmentStatus::Done)
        ->and($later->fresh()->status)->toBe(AppointmentStatus::Confirmed);
});

it('vende un paquete y emite su recibo con el precio actual', function () {
    $client = client();
    $pack = service('pack2');
    $pack->update(['price' => 320]);

    $package = app(LoyaltyService::class)->sellPackage($client, $pack, PaymentMethod::Card);

    $receipt = Receipt::query()->sole();
    expect($package->total_sessions)->toBe(6)
        ->and($package->used_sessions)->toBe(0)
        ->and((float) $package->price_paid)->toBe(320.0)
        ->and($receipt->concept)->toBe('Pack Reductor 02 · Abdomen, Cintura & Laterales · 6 sesiones')
        ->and((float) $receipt->amount)->toBe(320.0)
        ->and($receipt->payment_method)->toBe(PaymentMethod::Card);
});
