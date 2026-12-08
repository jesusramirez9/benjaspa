<?php

namespace App\Livewire\Landing;

use App\Enums\InquiryStatus;
use App\Http\Requests\StoreInquiryRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Models\Inquiry;
use App\Support\Phone;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

class ContactForm extends Component
{
    use ValidatesWithFormRequest;

    public string $name = '';

    public string $phone = '';

    public bool $accepts_privacy = false;

    public string $email = '';

    public string $service = 'Consulta general';

    public string $message = '';

    public bool $sent = false;

    public string $firstName = '';

    public function submit(): void
    {
        $this->validateWithRequest(StoreInquiryRequest::class);

        Inquiry::query()->create([
            'name' => trim($this->name),
            'phone' => Phone::normalize($this->phone),
            'email' => trim($this->email) ?: null,
            'service_label' => $this->service ?: 'Consulta general',
            'message' => trim($this->message),
            'status' => InquiryStatus::New,
        ]);

        $this->firstName = Str::before(trim($this->name), ' ');
        $this->sent = true;
    }

    public function again(): void
    {
        $this->reset();
    }

    public function render(): View
    {
        return view('livewire.landing.contact-form', [
            'services' => ['Consulta general', ...collect(SiteSettings::services())->where('is_active', true)->pluck('label')->all()],
        ]);
    }
}
