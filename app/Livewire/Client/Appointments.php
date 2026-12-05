<?php

namespace App\Livewire\Client;

use App\Enums\AppointmentStatus;
use App\Http\Requests\StoreAppointmentRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Mis sesiones')]
class Appointments extends Component
{
    use ValidatesWithFormRequest;

    public ?int $serviceId = null;

    public string $date = '';

    public string $time = '10:00';

    public function mount(): void
    {
        $this->serviceId = $this->treatmentOptions()->keys()->first();
    }

    public function book(): void
    {
        $this->validateWithRequest(StoreAppointmentRequest::class);

        Appointment::query()->create([
            'user_id' => auth()->id(),
            'service_id' => $this->serviceId,
            'date' => $this->date,
            'time' => $this->time,
            'status' => AppointmentStatus::Pending,
        ]);

        $this->reset('date');
        $this->dispatch('notify', message: 'Sesión separada. Te confirmaremos por WhatsApp.');
    }

    public function cancel(int $id): void
    {
        $appointment = Appointment::query()->findOrFail($id);
        Gate::authorize('cancel', $appointment);

        $appointment->update(['status' => AppointmentStatus::Cancelled]);
        $this->dispatch('notify', message: 'Sesión cancelada.');
    }

    /**
     * Tratamientos: primero los de sus paquetes activos, luego el resto.
     *
     * @return Collection<int, string>
     */
    private function treatmentOptions(): Collection
    {
        /** @var User $user */
        $user = auth()->user();

        $mine = $user->packages()->whereColumn('used_sessions', '<', 'total_sessions')->pluck('service_id');

        return Service::query()->active()->get()
            ->sortBy(fn (Service $s) => [$mine->contains($s->id) ? 0 : 1, $s->sort])
            ->mapWithKeys(fn (Service $s) => [$s->id => $s->name]);
    }

    public function render(): View
    {
        return view('livewire.client.appointments', [
            'appointments' => Appointment::query()->where('user_id', auth()->id())->upcoming()->with('service')->get(),
            'options' => $this->treatmentOptions()->all(),
            'times' => config('benya.times'),
            'today' => today()->toDateString(),
        ]);
    }
}
