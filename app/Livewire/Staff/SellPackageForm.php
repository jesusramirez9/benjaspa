<?php

namespace App\Livewire\Staff;

use App\Enums\PaymentMethod;
use App\Http\Requests\SellPackageRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\LoyaltyService;
use App\Support\Fmt;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SellPackageForm extends Component
{
    use ValidatesWithFormRequest;

    #[Locked]
    public int $clientId;

    public ?int $packageId = null;

    public string $paymentMethod = 'yape';

    public function mount(int $clientId): void
    {
        $this->clientId = $clientId;
        $this->packageId = Service::query()->active()->packages()->value('id');
    }

    public function submit(LoyaltyService $loyalty): void
    {
        $client = User::query()->clients()->findOrFail($this->clientId);
        $this->authorize('manageClient', $client);

        $this->validateWithRequest(SellPackageRequest::class);

        $loyalty->sellPackage($client, Service::query()->findOrFail($this->packageId), PaymentMethod::from($this->paymentMethod));

        $this->dispatch('client-updated');
        $this->dispatch('notify', message: 'Paquete asignado y recibo emitido.');
    }

    public function render(): View
    {
        return view('livewire.staff.sell-package-form', [
            'packages' => Service::query()->active()->packages()->get()
                ->mapWithKeys(fn (Service $s) => [$s->id => "{$s->name} · {$s->sessions} ses. · ".Fmt::money($s->price)])
                ->all(),
            'methods' => collect(PaymentMethod::cases())
                ->reject(fn (PaymentMethod $m) => $m === PaymentMethod::Club)
                ->mapWithKeys(fn (PaymentMethod $m) => [$m->value => $m->label()])
                ->all(),
        ]);
    }
}
