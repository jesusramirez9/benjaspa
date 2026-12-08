<?php

namespace App\Livewire;

use App\Support\Legal;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::site')]
#[Title('Política de privacidad — Benja Spa')]
class PrivacyPolicy extends Component
{
    public function render(): View
    {
        return view('livewire.privacy-policy', [
            'provider' => Legal::provider(),
            'whatsapp' => SiteSettings::whatsapp(),
        ])->layoutData([
            'description' => 'Cómo '.SiteSettings::businessName().' trata tus datos personales conforme a la Ley N.º 29733 de Protección de Datos Personales.',
        ]);
    }
}
