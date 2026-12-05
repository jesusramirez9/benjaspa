<?php

use App\Enums\AppointmentStatus;
use App\Livewire\Client\Appointments;
use App\Livewire\Client\Dashboard;
use App\Models\Appointment;
use Livewire\Livewire;

beforeEach(fn () => seedCatalog());

it('separa una nueva sesión pendiente', function () {
    $client = client();

    Livewire::actingAs($client)
        ->test(Appointments::class)
        ->set('serviceId', service('facial')->id)
        ->set('date', today()->addDays(5)->toDateString())
        ->set('time', '15:00')
        ->call('book')
        ->assertHasNoErrors()
        ->assertSee('Facial Glow');

    $appointment = Appointment::query()->sole();
    expect($appointment->user_id)->toBe($client->id)
        ->and($appointment->status)->toBe(AppointmentStatus::Pending)
        ->and($appointment->time)->toBe('15:00');
});

it('cancela solo sus propias sesiones', function () {
    $client = client();
    $mine = Appointment::factory()->for($client)->for(service('lipo'))->create();
    $other = Appointment::factory()->for(client())->for(service('lipo'))->create();

    Livewire::actingAs($client)->test(Appointments::class)->call('cancel', $mine->id);
    expect($mine->fresh()->status)->toBe(AppointmentStatus::Cancelled);

    Livewire::actingAs($client)->test(Appointments::class)->call('cancel', $other->id)->assertForbidden();
    expect($other->fresh()->status)->toBe(AppointmentStatus::Pending);
});

it('activa y desactiva los recordatorios por WhatsApp', function () {
    $client = client(['reminders_enabled' => true]);

    Livewire::actingAs($client)->test(Dashboard::class)
        ->call('toggleReminders')
        ->assertSee('Desactivados.');

    expect($client->profile->fresh()->reminders_enabled)->toBeFalse();
});
