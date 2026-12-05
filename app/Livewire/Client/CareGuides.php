<?php

namespace App\Livewire\Client;

use App\Models\CareGuide;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Cuidados')]
class CareGuides extends Component
{
    public function render(): View
    {
        /** @var User $client */
        $client = auth()->user();

        // Tratamientos de la clienta: paquetes, sesiones realizadas y citas.
        $mine = $client->packages()->pluck('service_id')
            ->merge($client->treatmentSessions()->pluck('service_id'))
            ->merge($client->appointments()->pluck('service_id'))
            ->unique();

        $guides = CareGuide::query()->orderBy('sort')->get()
            ->map(fn (CareGuide $g) => ['guide' => $g, 'mine' => $mine->intersect($g->service_ids ?? [])->isNotEmpty()])
            ->sortBy(fn (array $g) => $g['mine'] ? 0 : 1)
            ->values();

        return view('livewire.client.care-guides', ['guides' => $guides]);
    }
}
