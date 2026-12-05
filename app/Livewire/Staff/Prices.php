<?php

namespace App\Livewire\Staff;

use App\Http\Requests\UpdatePricesRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Service;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Precios de la web')]
class Prices extends Component
{
    use ValidatesWithFormRequest;

    /** @var array<string, string> */
    public array $prices = [];

    public const ROWS = [
        'carboxi' => ['Carboxiterapia corporal', 'Tratamientos corporales · 10 sesiones'],
        'lipo' => ['Liporeductor Intensivo', 'Tratamientos corporales · 10 sesiones'],
        'pack1' => ['Pack Reductor 01 · Abdomen & Cintura', 'Packs reductores · 5 sesiones'],
        'pack2' => ['Pack Reductor 02 · Abdomen, Cintura & Laterales', 'Packs reductores · 6 sesiones'],
        'pack3' => ['Pack Reductor 03 · Espalda Total', 'Packs reductores · 7 sesiones'],
        'pack4' => ['Pack Reductor 04 · Espalda + Brazos', 'Packs reductores · 8 sesiones'],
        'facial' => ['Facial Glow · precio promoción', 'Facial'],
        'facial_regular' => ['Facial Glow · precio regular (tachado)', 'Facial'],
        'makeup1' => ['Maquillaje de Promoción', 'Studio Makeup'],
        'makeup2' => ['Maquillaje + Peinado Básico', 'Studio Makeup'],
    ];

    public function mount(): void
    {
        Gate::authorize('updateAny', Service::class);
        $this->prices = $this->current();
    }

    /**
     * @return array<string, string>
     */
    private function current(): array
    {
        return collect(self::ROWS)->keys()
            ->mapWithKeys(fn (string $k) => [$k => number_format(SiteSettings::price($k), 2, '.', '')])
            ->all();
    }

    public function save(): void
    {
        Gate::authorize('updateAny', Service::class);

        $this->validateWithRequest(UpdatePricesRequest::class);
        $this->persist(array_map('floatval', $this->prices));
        $this->prices = $this->current();

        $this->dispatch('notify', message: 'Precios publicados en la web.');
    }

    public function discard(): void
    {
        $this->resetErrorBag();
        $this->prices = $this->current();
    }

    public function restore(): void
    {
        Gate::authorize('updateAny', Service::class);

        $this->persist(config('benya.default_prices'));
        $this->resetErrorBag();
        $this->prices = $this->current();

        $this->dispatch('notify', message: 'Precios originales restaurados.');
    }

    /**
     * @param  array<string, float>  $values
     */
    private function persist(array $values): void
    {
        DB::transaction(function () use ($values): void {
            foreach ($values as $key => $value) {
                if ($key === 'facial_regular') {
                    Service::query()->where('key', 'facial')->first()?->update(['regular_price' => $value]);

                    continue;
                }

                Service::query()->where('key', $key)->first()?->update(['price' => $value]);
            }
        });

        SiteSettings::flush();
    }

    public function render(): View
    {
        $current = $this->current();
        $dirty = collect($this->prices)->contains(fn ($v, $k) => (float) $v !== (float) ($current[$k] ?? 0) || ! is_numeric($v));

        return view('livewire.staff.prices', ['rows' => self::ROWS, 'dirty' => $dirty]);
    }
}
