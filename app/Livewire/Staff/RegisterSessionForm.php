<?php

namespace App\Livewire\Staff;

use App\Http\Requests\RegisterSessionRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Locked;
use Livewire\Component;

class RegisterSessionForm extends Component
{
    use ValidatesWithFormRequest;

    #[Locked]
    public int $clientId;

    public ?int $serviceId = null;

    public string $waist = '';

    public string $abdomen = '';

    public string $weight = '';

    public string $amount = '';

    public string $paymentMethod = 'package';

    public function mount(int $clientId): void
    {
        $this->clientId = $clientId;
        $this->serviceId = $this->options()->keys()->first();
    }

    public function submit(LoyaltyService $loyalty): void
    {
        $client = $this->client();
        $this->authorize('manageClient', $client);

        $this->validateWithRequest(RegisterSessionRequest::class);

        $session = $loyalty->registerSession(
            $client,
            Service::query()->findOrFail($this->serviceId),
            [
                'waist' => $this->waist,
                'abdomen' => $this->abdomen,
                'weight' => $this->weight,
                'amount' => $this->amount,
                'payment_method' => $this->paymentMethod,
            ],
            auth()->user(),
        );

        $this->reset('waist', 'abdomen', 'weight', 'amount');
        $this->dispatch('client-updated');
        $this->dispatch('notify', message: $session->is_free
            ? 'Sesión de regalo canjeada. Tarjeta reiniciada.'
            : 'Sesión registrada y sello agregado.');
    }

    private function client(): User
    {
        return User::query()->clients()->with('profile')->findOrFail($this->clientId);
    }

    /**
     * El tratamiento del paquete activo primero, luego todos los servicios.
     *
     * @return Collection<int, string>
     */
    private function options(): Collection
    {
        $active = $this->client()->activePackage();

        return Service::query()->active()->get()
            ->sortBy(fn (Service $s) => [$active?->service_id === $s->id ? 0 : 1, $s->sort])
            ->mapWithKeys(fn (Service $s) => [$s->id => $s->name]);
    }

    public function render(): View
    {
        $client = $this->client();

        return view('livewire.staff.register-session-form', [
            'options' => $this->options()->all(),
            'methods' => config('benya.payment_methods'),
            'isGift' => $client->profile?->hasGiftSession() ?? false,
        ]);
    }
}
