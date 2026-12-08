<?php

namespace App\Livewire\Landing;

use App\Enums\AppointmentStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Appointment;
use App\Models\Service;
use App\Support\Phone;
use App\Support\SiteSettings;
use App\Support\WhatsAppLink;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class BookingForm extends Component
{
    use ValidatesWithFormRequest;

    public string $service = 'lipo';

    public string $date = '';

    public string $time = '10:00';

    public string $name = '';

    public string $phone = '';

    public bool $accepts_privacy = false;

    public ?string $waLink = null;

    public function mount(): void
    {
        $user = auth()->user();

        if ($user?->isClient()) {
            $this->name = $user->name;
            $this->phone = substr((string) $user->phone, -9);
        }
    }

    #[On('book-service')]
    public function preselect(string $key): void
    {
        if (SiteSettings::service($key)) {
            $this->service = $key;
            $this->waLink = null;
        }
    }

    public function submit(): void
    {
        $this->validateWithRequest(StoreBookingRequest::class);

        $service = Service::query()->where('key', $this->service)->firstOrFail();
        $user = auth()->user();

        Appointment::query()->create([
            'user_id' => $user?->isClient() ? $user->id : null,
            'service_id' => $service->id,
            'guest_name' => trim($this->name),
            'guest_phone' => Phone::normalize($this->phone),
            'date' => $this->date,
            'time' => $this->time,
            'status' => AppointmentStatus::Pending,
        ]);

        $message = "Hola Benja Spa, quiero reservar una cita.\n"
            ."Tratamiento: {$service->label}\n"
            .'Fecha: '.Carbon::parse($this->date)->format('d/m/Y')."\n"
            ."Hora: {$this->time}\n"
            .'Nombre: '.trim($this->name);

        $this->waLink = WhatsAppLink::spa($message);

        $this->js('window.open('.json_encode($this->waLink).', "_blank")');
        $this->dispatch('notify', message: 'Solicitud registrada. Te confirmaremos por WhatsApp.');
    }

    public function again(): void
    {
        $this->reset('date', 'waLink');
    }

    public function render(): View
    {
        return view('livewire.landing.booking-form', [
            'services' => collect(SiteSettings::services())->where('is_active', true)->pluck('label', 'key')->all(),
            'times' => config('benya.times'),
            'today' => today()->toDateString(),
        ]);
    }
}
