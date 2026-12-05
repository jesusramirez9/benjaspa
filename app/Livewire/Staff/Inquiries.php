<?php

namespace App\Livewire\Staff;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Consultas')]
class Inquiries extends Component
{
    public ?int $selectedId = null;

    public function select(int $id): void
    {
        $inquiry = Inquiry::query()->findOrFail($id);
        Gate::authorize('view', $inquiry);

        $this->selectedId = $id;

        if ($inquiry->status === InquiryStatus::New) {
            $inquiry->update(['status' => InquiryStatus::Read]);
            $this->broadcastCount();
        }
    }

    public function markAnswered(): void
    {
        $inquiry = Inquiry::query()->findOrFail($this->selectedId);
        Gate::authorize('update', $inquiry);

        $inquiry->update(['status' => InquiryStatus::Answered, 'answered_by' => auth()->id()]);
        $this->broadcastCount();
        $this->dispatch('notify', message: 'Marcada como respondida.');
    }

    public function delete(): void
    {
        $inquiry = Inquiry::query()->findOrFail($this->selectedId);
        Gate::authorize('delete', $inquiry);

        $inquiry->delete();
        $this->selectedId = null;
        $this->broadcastCount();
        $this->dispatch('notify', message: 'Consulta eliminada.');
    }

    private function broadcastCount(): void
    {
        $this->dispatch('inquiries-changed', count: Inquiry::query()->where('status', InquiryStatus::New)->count());
    }

    public function render(): View
    {
        Gate::authorize('viewAny', Inquiry::class);

        $inquiries = Inquiry::query()->latest()->get();

        return view('livewire.staff.inquiries', [
            'inquiries' => $inquiries,
            'newCount' => $inquiries->where('status', InquiryStatus::New)->count(),
            'selected' => $this->selectedId ? $inquiries->firstWhere('id', $this->selectedId) : null,
        ]);
    }
}
