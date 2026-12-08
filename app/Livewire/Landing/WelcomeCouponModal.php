<?php

namespace App\Livewire\Landing;

use App\Http\Requests\StoreLeadRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Lead;
use App\Support\Phone;
use App\Support\SiteSettings;
use App\Support\WhatsAppLink;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class WelcomeCouponModal extends Component
{
    use ValidatesWithFormRequest;

    public bool $enabled = false;

    public string $name = '';

    public string $phone = '';

    public bool $accepts_privacy = false;

    public bool $sent = false;

    public function mount(): void
    {
        $this->enabled = SiteSettings::enabled('show_welcome_popup')
            && ! request()->cookie('benya_coupon_closed')
            && ! auth()->check();
    }

    public function submit(): void
    {
        $this->validateWithRequest(StoreLeadRequest::class);

        Lead::query()->create([
            'name' => trim($this->name),
            'phone' => Phone::normalize($this->phone),
            'coupon_code' => config('benya.welcome_coupon.code'),
            'source' => 'welcome_popup',
        ]);

        $this->sent = true;
    }

    public function render(): View
    {
        $code = config('benya.welcome_coupon.code');

        return view('livewire.landing.welcome-coupon-modal', [
            'code' => $code,
            'couponLink' => WhatsAppLink::spa('Hola Benja Spa, soy '.(trim($this->name) ?: 'nueva clienta').' ('.(Phone::format($this->phone) ?: '-')."). Quiero usar mi cupón {$code} en mi primera cita."),
        ]);
    }
}
