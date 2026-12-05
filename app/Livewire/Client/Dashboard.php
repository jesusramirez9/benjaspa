<?php

namespace App\Livewire\Client;

use App\Models\User;
use App\Support\ProgressStats;
use App\Support\WhatsAppLink;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Inicio')]
class Dashboard extends Component
{
    public function toggleReminders(): void
    {
        $profile = $this->client()->profile;
        $profile->update(['reminders_enabled' => ! $profile->reminders_enabled]);

        $this->dispatch('notify', message: $profile->reminders_enabled ? 'Recordatorios activados.' : 'Recordatorios desactivados.');
    }

    private function client(): User
    {
        /** @var User $user */
        $user = auth()->user();
        $user->loadMissing('profile');

        return $user;
    }

    public function render(): View
    {
        $client = $this->client();
        $next = $client->nextAppointment();
        $package = $client->activePackage();

        return view('livewire.client.dashboard', [
            'client' => $client,
            'profile' => $client->profile,
            'next' => $next,
            'package' => $package,
            'renewLink' => WhatsAppLink::spa("Hola, soy {$client->name}. Quiero renovar mi paquete".($package ? ' de '.$package->service->name : '').'.'),
            'stats' => ProgressStats::from($client->measurements()->orderBy('measured_at')->orderBy('id')->get()),
        ]);
    }
}
