<?php

namespace App\Livewire\Staff;

use App\Http\Requests\UploadSiteImageRequest;
use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts::portal')]
#[Title('Imágenes de la web')]
class Images extends Component
{
    use WithFileUploads;

    /** @var array<string, TemporaryUploadedFile|null> */
    public array $uploads = [];

    public function mount(): void
    {
        Gate::authorize('update', Setting::class);
    }

    /**
     * Al elegir un archivo se valida, se redimensiona (máx. 1600 px), se convierte a WebP y se publica.
     */
    public function updatedUploads(mixed $value, string $slot): void
    {
        Gate::authorize('update', Setting::class);

        if (! array_key_exists($slot, config('benya.images'))) {
            return;
        }

        $request = new UploadSiteImageRequest;
        $this->validate(
            ["uploads.$slot" => $request->rules()['uploads.*']],
            collect($request->messages())->mapWithKeys(fn ($m, $k) => [str_replace('*', $slot, $k) => $m])->all(),
        );

        /** @var TemporaryUploadedFile $file */
        $file = $this->uploads[$slot];

        try {
            $max = (int) config('benya.image_max_size', 1600);
            $encoded = Image::decodePath($file->getRealPath())
                ->scaleDown($max, $max)
                ->encode(new WebpEncoder(quality: 80));
        } catch (Throwable) {
            $this->addError("uploads.$slot", 'No se pudo leer la imagen.');

            return;
        }

        $path = 'site/'.$slot.'-'.Str::lower(Str::random(8)).'.webp';
        Storage::disk('public')->put($path, (string) $encoded);

        $this->deleteCustom($slot);
        Setting::putMany(["image_$slot" => $path]);

        unset($this->uploads[$slot]);
        $this->dispatch('notify', message: 'Imagen actualizada en la web.');
    }

    public function restore(string $slot): void
    {
        Gate::authorize('update', Setting::class);

        $this->deleteCustom($slot);
        Setting::putMany(["image_$slot" => null]);

        $this->dispatch('notify', message: 'Imagen original restaurada.');
    }

    private function deleteCustom(string $slot): void
    {
        $old = SiteSettings::imagePath($slot);

        if ($old && str_starts_with($old, 'site/')) {
            Storage::disk('public')->delete($old);
        }
    }

    public function render(): View
    {
        $rows = collect(Config::array('benya.images'))->map(fn (array $img, string $slot) => [
            'slot' => $slot,
            'label' => $img['label'],
            'src' => SiteSettings::imageUrl($slot),
            'custom' => (bool) SiteSettings::imagePath($slot),
        ]);

        return view('livewire.staff.images', ['rows' => $rows]);
    }
}
