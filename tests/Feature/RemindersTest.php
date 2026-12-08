<?php

use App\Jobs\SendAppointmentReminders;
use App\Models\Appointment;
use App\Notifications\AppointmentReminder;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => seedCatalog());

it('envía recordatorios de las citas de las próximas 24 horas', function () {
    Notification::fake();
    $this->travelTo(today()->setTime(9, 0));

    $soon = client();
    $later = client();
    $optOut = client(['reminders_enabled' => false]);

    $a = Appointment::factory()->for($soon)->for(service('lipo'))->confirmed()->create(['date' => today()->addDay(), 'time' => '08:00']);
    Appointment::factory()->for($later)->for(service('lipo'))->create(['date' => today()->addDays(3), 'time' => '10:00']);
    Appointment::factory()->for($optOut)->for(service('lipo'))->create(['date' => today()->addDay(), 'time' => '08:00']);

    (new SendAppointmentReminders)->handle();

    Notification::assertSentTo($soon, AppointmentReminder::class);
    Notification::assertNotSentTo($later, AppointmentReminder::class);
    Notification::assertNotSentTo($optOut, AppointmentReminder::class);
    expect($a->fresh()->reminded_at)->not->toBeNull();

    (new SendAppointmentReminders)->handle();
    Notification::assertSentToTimes($soon, AppointmentReminder::class, 1);
});

it('arma el mensaje del recordatorio', function () {
    $appointment = Appointment::factory()->for(client())->for(service('lipo'))->create(['date' => '2026-12-09', 'time' => '10:00']);
    $appointment->user->update(['name' => 'María López']);

    expect($appointment->fresh()->reminderText())
        ->toBe('Hola María, te recordamos tu sesión en Benja Spa el miércoles 9 de diciembre a las 10:00 (Liporeductor Intensivo). Responde SÍ para confirmar. #BenjaSpaPiensaEnTi');
});
