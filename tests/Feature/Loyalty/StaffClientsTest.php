<?php

use App\Livewire\Staff\RegisterSessionForm;
use App\Livewire\Staff\SellPackageForm;
use App\Models\ClientPackage;
use App\Models\Receipt;
use App\Models\User;
use Livewire\Livewire;

beforeEach(fn () => seedCatalog());

it('registra una sesión desde la ficha de la clienta', function () {
    $staff = User::factory()->staff()->create();
    $client = client(['stamps' => 2]);
    $lipo = service('lipo');
    ClientPackage::factory()->for($client)->for($lipo)->create(['total_sessions' => 10, 'used_sessions' => 3]);

    Livewire::actingAs($staff)
        ->test(RegisterSessionForm::class, ['clientId' => $client->id])
        ->assertSet('serviceId', $lipo->id)
        ->set('waist', '79.4')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertDispatched('client-updated');

    expect($client->profile->fresh()->stamps)->toBe(3)
        ->and($client->packages()->first()->used_sessions)->toBe(4);
});

it('muestra "Canjear sesión de regalo" cuando la clienta tiene 9 sellos', function () {
    Livewire::actingAs(User::factory()->staff()->create())
        ->test(RegisterSessionForm::class, ['clientId' => client(['stamps' => 9])->id])
        ->assertSee('Canjear sesión de regalo');
});

it('valida los datos de la sesión en español', function () {
    Livewire::actingAs(User::factory()->staff()->create())
        ->test(RegisterSessionForm::class, ['clientId' => client()->id])
        ->set('amount', '-5')
        ->set('waist', 'abc')
        ->call('submit')
        ->assertHasErrors(['amount' => 'min', 'waist' => 'numeric'])
        ->assertSee('El monto no puede ser negativo.');
});

it('vende un paquete desde la ficha', function () {
    $client = client();

    Livewire::actingAs(User::factory()->staff()->create())
        ->test(SellPackageForm::class, ['clientId' => $client->id])
        ->set('packageId', service('pack3')->id)
        ->set('paymentMethod', 'cash')
        ->call('submit')
        ->assertHasNoErrors();

    expect($client->packages()->sole()->total_sessions)->toBe(7)
        ->and(Receipt::query()->sole()->number)->toBe('B001-0001');
});

it('no permite a una clienta registrar sesiones', function () {
    $client = client();

    Livewire::actingAs($client)
        ->test(RegisterSessionForm::class, ['clientId' => $client->id])
        ->call('submit')
        ->assertForbidden();
});
