<?php

namespace App\Livewire\Staff;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Agenda')]
class Agenda extends Component
{
    public function confirm(int $id): void
    {
        $appointment = Appointment::query()->findOrFail($id);
        Gate::authorize('confirm', $appointment);

        $appointment->update(['status' => AppointmentStatus::Confirmed]);
        $this->dispatch('notify', message: 'Sesión confirmada.');
    }

    public function cancel(int $id): void
    {
        $appointment = Appointment::query()->findOrFail($id);
        Gate::authorize('cancel', $appointment);

        $appointment->update(['status' => AppointmentStatus::Cancelled]);
        $this->dispatch('notify', message: 'Cita cancelada.');
    }

    public function render(): View
    {
        Gate::authorize('viewAny', Appointment::class);

        return view('livewire.staff.agenda', [
            'appointments' => Appointment::query()->upcoming()->with(['user', 'service'])->get(),
        ]);
    }
}
