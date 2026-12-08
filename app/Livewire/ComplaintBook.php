<?php

namespace App\Livewire;

use App\Enums\ComplaintStatus;
use App\Http\Requests\StoreComplaintRequest;
use App\Livewire\Concerns\ValidatesWithFormRequest;
use App\Mail\ComplaintReceived;
use App\Models\Complaint;
use App\Support\Legal;
use App\Support\Phone;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

#[Layout('layouts::site')]
#[Title('Libro de Reclamaciones — Benja Spa')]
class ComplaintBook extends Component
{
    use ValidatesWithFormRequest;

    public string $name = '';

    public string $document_type = 'DNI';

    public string $document_number = '';

    public string $address = '';

    public string $phone = '';

    public string $email = '';

    public bool $is_minor = false;

    public string $guardian_name = '';

    public string $item_type = 'service';

    public string $amount = '';

    public string $item_description = '';

    public string $type = 'claim';

    public string $detail = '';

    public string $request = '';

    public bool $accepts_privacy = false;

    public ?int $complaintId = null;

    public function submit(): void
    {
        $key = 'complaint:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('name', 'Recibimos varios reclamos desde tu conexión. Intenta de nuevo en una hora o escríbenos por WhatsApp.');

            return;
        }

        $this->validateWithRequest(StoreComplaintRequest::class);
        RateLimiter::hit($key, 3600);

        $complaint = Complaint::query()->create([
            'name' => trim($this->name),
            'document_type' => $this->document_type,
            'document_number' => strtoupper(trim($this->document_number)),
            'address' => trim($this->address),
            'phone' => $this->phone !== '' ? Phone::normalize($this->phone) : null,
            'email' => trim($this->email),
            'is_minor' => $this->is_minor,
            'guardian_name' => $this->is_minor ? trim($this->guardian_name) : null,
            'item_type' => $this->item_type,
            'amount' => $this->amount !== '' ? $this->amount : null,
            'item_description' => trim($this->item_description),
            'type' => $this->type,
            'detail' => trim($this->detail),
            'request' => trim($this->request),
            'status' => ComplaintStatus::Pending,
        ])->refresh();

        // La constancia se envía al consumidor y en copia al correo legal del spa.
        try {
            $mail = Mail::to($complaint->email);
            if ($legal = SiteSettings::get('legal_email')) {
                $mail->bcc($legal);
            }
            $mail->send(new ComplaintReceived($complaint));
        } catch (Throwable $e) {
            Log::error('No se pudo enviar la constancia del reclamo '.$complaint->code, ['error' => $e->getMessage()]);
        }

        $this->complaintId = $complaint->id;
    }

    public function render(): View
    {
        return view('livewire.complaint-book', [
            'provider' => Legal::provider(),
            'complaint' => $this->complaintId ? Complaint::query()->find($this->complaintId) : null,
            'documentTypes' => Complaint::DOCUMENT_TYPES,
            'itemTypes' => Complaint::ITEM_TYPES,
        ])->layoutData([
            'description' => 'Libro de Reclamaciones virtual de '.SiteSettings::businessName().'. Registra tu reclamo o queja y recibe la constancia en tu correo.',
        ]);
    }
}
