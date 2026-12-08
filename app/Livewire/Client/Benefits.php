<?php

namespace App\Livewire\Client;

use App\Models\User;
use App\Support\WhatsAppLink;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Beneficios')]
class Benefits extends Component
{
    public function render(): View
    {
        /** @var User $client */
        $client = auth()->user();
        $client->load(['profile', 'coupons', 'giftCards.service']);
        $code = $client->profile->referral_code;

        return view('livewire.client.benefits', [
            'profile' => $client->profile,
            'coupons' => $client->coupons->sortBy(fn ($c) => [$c->used_at ? 1 : 0, -$c->id])->values(),
            'giftCards' => $client->giftCards,
            'shareLink' => WhatsAppLink::share("Te invito a Benja Spa. Usa mi código {$code} en tu primera cita y ambas recibimos una sesión extra. Regístrate aquí: ".route('register', ['ref' => $code])),
        ]);
    }
}
