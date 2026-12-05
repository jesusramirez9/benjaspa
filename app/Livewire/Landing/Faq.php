<?php

namespace App\Livewire\Landing;

use App\Support\Phone;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Faq extends Component
{
    /**
     * @return list<array{q: string, a: string}>
     */
    public function faqs(): array
    {
        $wa1 = Phone::format(SiteSettings::get('whatsapp_primary'));
        $wa2 = SiteSettings::get('whatsapp_secondary');
        $phone = SiteSettings::get('phone');

        $contact = 'Usa el formulario de reserva o escríbenos al WhatsApp '.$wa1
            .($wa2 ? ' / '.Phone::format($wa2) : '').'.'
            .($phone ? ' También puedes llamar al '.Phone::format($phone).'.' : '');

        return [
            ['q' => '¿Cuántas sesiones necesito?', 'a' => 'Depende de tu objetivo y de la evaluación inicial. Nuestros packs van de 5 a 10 sesiones y te recomendamos el ideal en tu primera visita.'],
            ['q' => '¿Quiénes no pueden realizarse tratamientos reductores?', 'a' => 'No se recomiendan durante el embarazo o lactancia, ni en personas con marcapasos, enfermedades cardíacas, cáncer, problemas de coagulación o infecciones en la zona. Siempre hacemos una evaluación previa.'],
            ['q' => '¿Los tratamientos duelen?', 'a' => 'La mayoría son cómodos. En carboxiterapia puedes sentir una leve presión o calor que desaparece en minutos.'],
            ['q' => '¿Qué cuidados debo tener después?', 'a' => 'Toma al menos 2 litros de agua al día, mantén una alimentación balanceada, evita el alcohol y el exceso de sal, y realiza actividad física para potenciar tus resultados.'],
            ['q' => '¿Cada cuánto son las sesiones?', 'a' => 'Armamos tu calendario en la evaluación, según el tratamiento y tu disponibilidad.'],
            ['q' => '¿Cómo separo mi cita?', 'a' => $contact],
        ];
    }

    public function render(): View
    {
        return view('livewire.landing.faq', ['faqs' => $this->faqs()]);
    }
}
