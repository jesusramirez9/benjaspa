<?php

namespace App\Livewire\Staff;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Clientas')]
class Clients extends Component
{
    #[Url(as: 'clienta')]
    public ?int $selectedId = null;

    public string $search = '';

    public function select(int $id): void
    {
        $this->selectedId = $id;
    }

    #[On('client-updated')]
    public function refreshClient(): void
    {
        // Vuelve a renderizar la ficha y la lista con los datos nuevos.
    }

    public function render(): View
    {
        $clients = User::query()
            ->clients()
            ->with(['profile', 'packages' => fn ($q) => $q->whereColumn('used_sessions', '<', 'total_sessions')])
            ->when($this->search !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")))
            ->orderBy('name')
            ->get();

        $selected = $this->selectedId
            ? User::query()->clients()->with('profile')->find($this->selectedId)
            : $clients->first();

        if ($selected) {
            $this->authorize('view', $selected);
        }

        return view('livewire.staff.clients', [
            'clients' => $clients,
            'selected' => $selected,
            'package' => $selected?->activePackage(),
            'receipts' => $selected?->receipts()->orderByDesc('issued_at')->orderByDesc('sequence')->limit(4)->get() ?? collect(),
        ]);
    }
}
