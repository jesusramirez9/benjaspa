<?php

use App\Enums\ComplaintStatus;
use App\Livewire\ComplaintBook;
use App\Livewire\Staff\Complaints;
use App\Mail\ComplaintAnswered;
use App\Mail\ComplaintReceived;
use App\Models\Complaint;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

beforeEach(function () {
    seedCatalog();
    Setting::putMany(['business_name' => 'Benja Spa E.I.R.L.', 'ruc' => '20123456789', 'legal_email' => 'reclamos@benjaspa.pe']);
    Mail::fake();
});

function fillComplaint(): Testable
{
    return Livewire::test(ComplaintBook::class)
        ->set('name', 'Lucía Torres Ramos')
        ->set('document_type', 'DNI')
        ->set('document_number', '45678912')
        ->set('address', 'Av. Arequipa 123, Lima')
        ->set('email', 'lucia@correo.com')
        ->set('item_type', 'service')
        ->set('amount', '300')
        ->set('item_description', 'Pack Reductor 02')
        ->set('type', 'claim')
        ->set('detail', 'No me atendieron en el horario reservado.')
        ->set('request', 'Reprogramar la sesión sin costo.')
        ->set('accepts_privacy', true);
}

it('muestra el libro de reclamaciones con los datos del proveedor', function () {
    $this->get('/libro-de-reclamaciones')
        ->assertOk()
        ->assertSee('Libro de Reclamaciones')
        ->assertSee('Benja Spa E.I.R.L.')
        ->assertSee('20123456789')
        ->assertSee('INDECOPI');
});

it('registra el reclamo, genera el código y envía la constancia', function () {
    fillComplaint()
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSee('Tu hoja de reclamación es la N.º R-');

    $complaint = Complaint::query()->sole();
    expect($complaint->code)->toBe(sprintf('R-%s-%06d', now()->format('Y'), $complaint->id))
        ->and($complaint->status)->toBe(ComplaintStatus::Pending)
        ->and($complaint->amount)->toBe('300.00');

    Mail::assertSent(ComplaintReceived::class, fn ($mail) => $mail->hasTo('lucia@correo.com') && $mail->hasBcc('reclamos@benjaspa.pe'));
});

it('valida los campos obligatorios, la privacidad y el apoderado de menores', function () {
    Livewire::test(ComplaintBook::class)
        ->set('is_minor', true)
        ->call('submit')
        ->assertHasErrors(['name', 'document_number', 'address', 'email', 'item_description', 'detail', 'request', 'guardian_name', 'accepts_privacy']);

    expect(Complaint::query()->count())->toBe(0);
});

it('calcula el plazo de respuesta en 15 días hábiles', function () {
    $this->travelTo(now()->parse('2026-12-07 10:00')); // lunes
    fillComplaint()->call('submit');

    expect(Complaint::query()->sole()->dueDate()->toDateString())->toBe('2026-12-28');
});

it('permite al personal responder el reclamo y envía la respuesta', function () {
    fillComplaint()->call('submit');
    $complaint = Complaint::query()->sole();
    $staff = User::factory()->admin()->create();

    $this->actingAs($staff)->get('/panel/reclamaciones')->assertOk()->assertSee($complaint->code);

    Livewire::actingAs($staff)
        ->test(Complaints::class)
        ->call('select', $complaint->id)
        ->set('response', 'Reprogramamos tu sesión para el lunes sin costo adicional.')
        ->call('respond')
        ->assertHasNoErrors()
        ->assertDispatched('complaints-changed', count: 0);

    expect($complaint->fresh())
        ->status->toBe(ComplaintStatus::Answered)
        ->responded_by->toBe($staff->id);

    Mail::assertSent(ComplaintAnswered::class, fn ($mail) => $mail->hasTo('lucia@correo.com'));
});

it('no deja a las clientas entrar al libro del panel', function () {
    $this->actingAs(client())->get('/panel/reclamaciones')->assertForbidden();
});
