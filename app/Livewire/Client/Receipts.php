<?php

namespace App\Livewire\Client;

use App\Models\Receipt;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Mis recibos')]
class Receipts extends Component
{
    public ?int $openId = null;

    public function open(int $id): void
    {
        Gate::authorize('view', Receipt::query()->findOrFail($id));
        $this->openId = $id;
    }

    public function close(): void
    {
        $this->openId = null;
    }

    public function render(): View
    {
        $open = $this->openId ? Receipt::query()->whereKey($this->openId)->where('user_id', auth()->id())->first() : null;

        return view('livewire.client.receipts', [
            'receipts' => Receipt::query()->where('user_id', auth()->id())->orderByDesc('issued_at')->orderByDesc('sequence')->get(),
            'open' => $open,
        ]);
    }
}
