<?php

namespace App\Livewire\Landing;

use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class TreatmentQuiz extends Component
{
    public ?int $selected = null;

    /**
     * @return list<array{label: string, name: string, why: string, detail: string, service: string}>
     */
    public static function options(): array
    {
        return [
            ['label' => 'Abdomen y cintura', 'name' => 'Liporeductor Intensivo', 'why' => '8 tecnologías combinadas (carboxiterapia, criogel, drenaje, lipoláser y más) enfocadas en abdomen y cintura.', 'detail' => '10 sesiones · 50 min', 'service' => 'lipo'],
            ['label' => 'Rollitos laterales', 'name' => 'Pack Reductor 02', 'why' => 'Trabaja abdomen, cintura y laterales con ultracavitación y lipoláser.', 'detail' => '6 sesiones', 'service' => 'pack2'],
            ['label' => 'Espalda', 'name' => 'Pack Reductor 03', 'why' => 'Espalda alta y baja con vacunterapia.', 'detail' => '7 sesiones', 'service' => 'pack3'],
            ['label' => 'Espalda y brazos', 'name' => 'Pack Reductor 04', 'why' => 'Espalda y brazos con ultracavitación y vacunterapia.', 'detail' => '8 sesiones', 'service' => 'pack4'],
            ['label' => 'Celulitis o flacidez', 'name' => 'Carboxiterapia corporal', 'why' => 'Atenúa la celulitis y mejora la firmeza y textura de la piel en abdomen, espalda, piernas, caderas y brazos.', 'detail' => '10 sesiones', 'service' => 'carboxi'],
            ['label' => 'Piel del rostro', 'name' => 'Facial Glow', 'why' => 'Limpieza facial profunda para renovar, hidratar y darle a tu piel un glow radiante.', 'detail' => 'Precio promocional', 'service' => 'facial'],
            ['label' => 'Un evento especial', 'name' => 'Maquillaje + Peinado', 'why' => 'Maquillaje profesional, pestañas postizas y peinado básico para tu noche.', 'detail' => 'Studio Makeup', 'service' => 'makeup2'],
        ];
    }

    public function pick(int $index): void
    {
        $this->selected = array_key_exists($index, self::options()) ? $index : null;
    }

    public function book(): void
    {
        if ($this->selected === null) {
            return;
        }

        $this->dispatch('book-service', key: self::options()[$this->selected]['service'])->to(BookingForm::class);
        $this->js("document.getElementById('reserva')?.scrollIntoView({ behavior: 'smooth' })");
    }

    public function render(): View
    {
        $result = $this->selected !== null ? self::options()[$this->selected] : null;

        return view('livewire.landing.treatment-quiz', [
            'options' => self::options(),
            'result' => $result,
            'price' => $result ? SiteSettings::price($result['service']) : null,
        ]);
    }
}
