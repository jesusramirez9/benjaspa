<?php

namespace App\Livewire\Staff;

use App\Http\Requests\UpdateContactSettingsRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Setting;
use App\Support\Phone;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Contacto y horarios')]
class ContactSettings extends Component
{
    use ValidatesWithFormRequest;

    public const TEXT_FIELDS = [
        'whatsapp_primary', 'whatsapp_secondary', 'phone', 'address', 'address_reference',
        'hours_weekdays', 'hours_saturday', 'hours_sunday',
        'instagram_url', 'facebook_url', 'tiktok_url',
        'business_name', 'ruc', 'legal_email',
    ];

    public const TOGGLES = ['show_christmas_promo', 'show_makeup', 'show_welcome_popup'];

    /** @var array<string, string|bool> */
    public array $form = [];

    public function mount(): void
    {
        Gate::authorize('update', Setting::class);
        $this->form = $this->current();
    }

    /**
     * @return array<string, string|bool>
     */
    private function current(): array
    {
        $settings = SiteSettings::all()['settings'];

        return [
            ...collect(self::TEXT_FIELDS)->mapWithKeys(fn ($k) => [$k => (string) ($settings[$k] ?? '')])->all(),
            ...collect(self::TOGGLES)->mapWithKeys(fn ($k) => [$k => (bool) (int) ($settings[$k] ?? 0)])->all(),
        ];
    }

    public function save(): void
    {
        Gate::authorize('update', Setting::class);

        $this->validateWithRequest(UpdateContactSettingsRequest::class);

        $values = $this->form;
        foreach (['whatsapp_primary', 'whatsapp_secondary', 'phone'] as $phoneField) {
            $digits = Phone::digits((string) $values[$phoneField]);
            $values[$phoneField] = strlen($digits) === 11 && str_starts_with($digits, '51') ? substr($digits, 2) : $digits;
        }
        foreach (self::TOGGLES as $toggle) {
            $values[$toggle] = $values[$toggle] ? '1' : '0';
        }

        Setting::putMany(array_map(fn ($v) => is_string($v) ? trim($v) : $v, $values));
        $this->form = $this->current();

        $this->dispatch('notify', message: 'Datos de contacto publicados en la web.');
    }

    public function discard(): void
    {
        $this->resetErrorBag();
        $this->form = $this->current();
    }

    public function render(): View
    {
        $address = trim((string) ($this->form['address'] ?? ''));

        return view('livewire.staff.contact-settings', [
            'dirty' => $this->form != $this->current(),
            'mapSrc' => $address !== ''
                ? 'https://www.google.com/maps?q='.rawurlencode(trim($address.' '.($this->form['address_reference'] ?? ''))).'&output=embed'
                : null,
            'groups' => [
                'Teléfonos' => [
                    ['whatsapp_primary', 'WhatsApp principal', 'Se usa en todos los botones de WhatsApp de la web', '9XX XXX XXX'],
                    ['whatsapp_secondary', 'WhatsApp secundario', 'Opcional', '9XX XXX XXX'],
                    ['phone', 'Teléfono fijo', 'Opcional', 'XXX XXXX'],
                ],
                'Ubicación' => [
                    ['address', 'Dirección', 'Con distrito y ciudad para que el mapa la encuentre', 'Av. Ejemplo 123, Distrito, Lima'],
                    ['address_reference', 'Referencia', 'Opcional', 'Frente al parque…, 2.º piso'],
                ],
                'Horarios' => [
                    ['hours_weekdays', 'Lunes a viernes', '', '9:00 a. m. – 8:00 p. m.'],
                    ['hours_saturday', 'Sábado', '', '9:00 a. m. – 6:00 p. m.'],
                    ['hours_sunday', 'Domingo', '', 'Con cita previa'],
                ],
                'Redes sociales' => [
                    ['instagram_url', 'Instagram', 'Enlace completo. Si lo dejas vacío no aparece en la web', 'https://www.instagram.com/benjaspa'],
                    ['facebook_url', 'Facebook', 'Opcional', 'https://www.facebook.com/benjaspa'],
                    ['tiktok_url', 'TikTok', 'Opcional', 'https://www.tiktok.com/@benjaspa'],
                ],
                'Datos legales' => [
                    ['business_name', 'Razón social', 'Aparece en el Libro de Reclamaciones, la Política de privacidad y el pie de página', 'Benja Spa E.I.R.L.'],
                    ['ruc', 'RUC', '11 dígitos', '20XXXXXXXXX'],
                    ['legal_email', 'Correo para reclamos y datos personales', 'Aquí llegan las copias de los reclamos y las solicitudes de privacidad', 'reclamos@benjaspa.pe'],
                ],
            ],
            'toggles' => [
                'show_christmas_promo' => 'Mostrar Facial Glow Navideño',
                'show_makeup' => 'Mostrar Studio Makeup',
                'show_welcome_popup' => 'Mostrar popup de cupón de bienvenida',
            ],
        ]);
    }
}
