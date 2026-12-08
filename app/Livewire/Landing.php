<?php

namespace App\Livewire;

use App\Models\BeforeAfter;
use App\Models\Testimonial;
use App\Support\Seo;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::site')]
#[Title('Benja Spa — Estética, Belleza y Salud')]
class Landing extends Component
{
    public function render(): View
    {
        $settings = SiteSettings::all()['settings'];

        return view('livewire.landing', [
            'svc' => SiteSettings::services(),
            'images' => collect(Config::array('benya.images'))->keys()->mapWithKeys(fn (string $k) => [$k => SiteSettings::imageUrl($k)])->all(),
            'packsFrom' => SiteSettings::packsFrom(),
            'settings' => $settings,
            'showChristmas' => SiteSettings::enabled('show_christmas_promo'),
            'showMakeup' => SiteSettings::enabled('show_makeup'),
            'mapSrc' => SiteSettings::mapSrc(),
            'testimonials' => Testimonial::query()->where('is_published', true)->orderBy('sort')->get(),
            'beforeAfters' => BeforeAfter::query()->where('is_published', true)->orderBy('sort')->get(),
        ])->layoutData([
            'jsonLd' => Seo::localBusiness(),
        ]);
    }
}
