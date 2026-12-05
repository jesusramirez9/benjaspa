<?php

namespace App\Livewire\Client;

use App\Models\Measurement;
use App\Support\Fmt;
use App\Support\ProgressStats;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::portal')]
#[Title('Mi progreso')]
class Progress extends Component
{
    public function render(): View
    {
        $measurements = Measurement::query()
            ->where('user_id', auth()->id())
            ->orderBy('measured_at')
            ->orderBy('id')
            ->get();

        $waists = $measurements->pluck('waist')->filter()->map(fn ($v) => (float) $v);
        $min = $waists->min();
        $max = $waists->max();

        $bars = $measurements->filter(fn (Measurement $m) => $m->waist !== null)->values()->map(fn (Measurement $m, int $i) => [
            'value' => Fmt::number($m->waist),
            'label' => 'S'.($i + 1).' · '.Fmt::dateShort($m->measured_at),
            'height' => $max == $min ? 120 : 40 + ((float) $m->waist - $min) / ($max - $min) * 120,
        ]);

        return view('livewire.client.progress', [
            'stats' => ProgressStats::from($measurements),
            'bars' => $bars,
            'rows' => $measurements->reverse()->values(),
        ]);
    }
}
