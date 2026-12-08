<?php

use App\Enums\AppointmentStatus;
use App\Enums\InquiryStatus;
use App\Livewire\Landing\BookingForm;
use App\Livewire\Landing\ContactForm;
use App\Livewire\Landing\TreatmentQuiz;
use App\Livewire\Landing\WelcomeCouponModal;
use App\Livewire\Staff\Prices;
use App\Models\Appointment;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\User;
use App\Support\SiteSettings;
use Livewire\Livewire;

beforeEach(fn () => seedCatalog());

it('guarda la consulta del formulario de contacto', function () {
    Livewire::test(ContactForm::class)
        ->set('name', 'Lucía Torres')
        ->set('phone', '955 111 222')
        ->set('message', '¿Atienden los domingos?')
        ->set('accepts_privacy', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSee('Gracias, Lucía. Te responderemos muy pronto.');

    $inquiry = Inquiry::query()->sole();
    expect($inquiry->status)->toBe(InquiryStatus::New)
        ->and($inquiry->phone)->toBe('51955111222')
        ->and($inquiry->service_label)->toBe('Consulta general');
});

it('exige un WhatsApp o un correo en la consulta', function () {
    Livewire::test(ContactForm::class)
        ->set('name', 'Lucía')
        ->set('message', 'Hola')
        ->call('submit')
        ->assertHasErrors(['phone', 'email'])
        ->assertSee('Completa tu nombre, un WhatsApp o correo y tu mensaje.');

    expect(Inquiry::query()->count())->toBe(0);
});

it('crea una cita pendiente al reservar y abre WhatsApp', function () {
    $date = today()->addDays(2)->toDateString();

    Livewire::test(BookingForm::class)
        ->set('service', 'pack2')
        ->set('date', $date)
        ->set('time', '11:00')
        ->set('name', 'Andrea Salas')
        ->set('accepts_privacy', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('waLink', fn (string $link) => str_starts_with($link, 'https://wa.me/51949836018?text=') && str_contains(urldecode($link), 'Tratamiento: Pack Reductor 02'));

    $appointment = Appointment::query()->sole();
    expect($appointment->status)->toBe(AppointmentStatus::Pending)
        ->and($appointment->guest_name)->toBe('Andrea Salas')
        ->and($appointment->service->key)->toBe('pack2');
});

it('no permite reservar en una fecha pasada', function () {
    Livewire::test(BookingForm::class)
        ->set('date', today()->subDay()->toDateString())
        ->set('name', 'Andrea')
        ->call('submit')
        ->assertHasErrors(['date' => 'after_or_equal']);
});

it('recomienda un tratamiento y lo preselecciona en la reserva', function () {
    Livewire::test(TreatmentQuiz::class)
        ->call('pick', 2)
        ->assertSee('Pack Reductor 03')
        ->assertSee('S/ 380.00')
        ->call('book')
        ->assertDispatched('book-service', key: 'pack3');

    Livewire::test(BookingForm::class)
        ->dispatch('book-service', key: 'pack3')
        ->assertSet('service', 'pack3');
});

it('guarda el lead del popup y muestra el cupón', function () {
    Livewire::test(WelcomeCouponModal::class)
        ->set('name', 'Carla')
        ->set('phone', '998877665')
        ->set('accepts_privacy', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSee('BENJA10');

    expect(Lead::query()->sole()->phone)->toBe('51998877665');
});

it('actualiza la landing al guardar precios (invalida la caché)', function () {
    expect(SiteSettings::price('pack1'))->toBe(200.0);

    Livewire::actingAs(User::factory()->admin()->create())
        ->test(Prices::class)
        ->set('prices.pack1', '180')
        ->call('save')
        ->assertHasNoErrors();

    expect(SiteSettings::price('pack1'))->toBe(180.0)
        ->and(SiteSettings::packsFrom())->toBe(180.0);

    $this->get('/')->assertSee('S/ 180.00');
});

it('rechaza precios negativos', function () {
    Livewire::actingAs(User::factory()->admin()->create())
        ->test(Prices::class)
        ->set('prices.lipo', '-1')
        ->call('save')
        ->assertHasErrors(['prices.lipo']);
});

it('exige aceptar la política de privacidad en los formularios', function (string $component, array $data) {
    $test = Livewire::test($component);
    foreach ($data as $key => $value) {
        $test->set($key, $value);
    }

    $test->call('submit')->assertHasErrors(['accepts_privacy' => 'accepted']);
})->with([
    'consulta' => [ContactForm::class, ['name' => 'Lucía', 'phone' => '955111222', 'message' => 'Hola']],
    'reserva' => [BookingForm::class, ['name' => 'Andrea', 'date' => today()->addDay()->toDateString()]],
    'cupón' => [WelcomeCouponModal::class, ['name' => 'Carla', 'phone' => '998877665']],
]);
