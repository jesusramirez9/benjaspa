<?php

use App\Enums\InquiryStatus;
use App\Livewire\Staff\Inquiries;
use App\Models\Inquiry;
use App\Models\User;
use Livewire\Livewire;

it('marca como leída una consulta nueva al abrirla y actualiza el contador', function () {
    $inquiry = Inquiry::factory()->create(['email' => 'lucia@correo.com']);
    Inquiry::factory()->create();

    Livewire::actingAs(User::factory()->staff()->create())
        ->test(Inquiries::class)
        ->assertSee('2 consultas · 2 nuevas')
        ->call('select', $inquiry->id)
        ->assertDispatched('inquiries-changed', count: 1)
        ->assertSee('Responder por WhatsApp')
        ->assertSee('Responder por correo')
        ->call('markAnswered');

    expect($inquiry->fresh()->status)->toBe(InquiryStatus::Answered);
});

it('elimina una consulta', function () {
    $inquiry = Inquiry::factory()->create();

    Livewire::actingAs(User::factory()->staff()->create())
        ->test(Inquiries::class)
        ->call('select', $inquiry->id)
        ->call('delete')
        ->assertSee('Selecciona una consulta para leerla');

    expect(Inquiry::query()->count())->toBe(0);
});
