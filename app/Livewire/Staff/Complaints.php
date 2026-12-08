<?php

namespace App\Livewire\Staff;

use App\Enums\ComplaintStatus;
use App\Mail\ComplaintAnswered;
use App\Models\Complaint;
use App\Support\Legal;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

#[Layout('layouts::portal')]
#[Title('Libro de Reclamaciones')]
class Complaints extends Component
{
    public ?int $selectedId = null;

    public string $response = '';

    public function select(int $id): void
    {
        Gate::authorize('view', Complaint::query()->findOrFail($id));

        $this->selectedId = $id;
        $this->response = '';
        $this->resetErrorBag();
    }

    public function respond(): void
    {
        $complaint = Complaint::query()->findOrFail($this->selectedId);
        Gate::authorize('update', $complaint);

        $this->validate(
            ['response' => ['required', 'string', 'min:10', 'max:3000']],
            ['response.required' => 'Escribe la respuesta para el consumidor.', 'response.min' => 'La respuesta es muy corta.'],
        );

        $complaint->update([
            'response' => trim($this->response),
            'status' => ComplaintStatus::Answered,
            'responded_at' => now(),
            'responded_by' => auth()->id(),
        ]);

        try {
            Mail::to($complaint->email)->send(new ComplaintAnswered($complaint));
            $message = 'Respuesta enviada a '.$complaint->email.'.';
        } catch (Throwable $e) {
            Log::error('No se pudo enviar la respuesta del reclamo '.$complaint->code, ['error' => $e->getMessage()]);
            $message = 'Respuesta guardada, pero no se pudo enviar el correo. Contacta al consumidor directamente.';
        }

        $this->response = '';
        $this->dispatch('complaints-changed', count: Complaint::query()->where('status', ComplaintStatus::Pending)->count());
        $this->dispatch('notify', message: $message);
    }

    public function render(): View
    {
        Gate::authorize('viewAny', Complaint::class);

        $complaints = Complaint::query()->latest()->get();

        return view('livewire.staff.complaints', [
            'complaints' => $complaints,
            'pendingCount' => $complaints->where('status', ComplaintStatus::Pending)->count(),
            'selected' => $this->selectedId ? $complaints->firstWhere('id', $this->selectedId) : null,
            'provider' => Legal::provider(),
        ]);
    }
}
