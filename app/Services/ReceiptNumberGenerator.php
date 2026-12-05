<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Emite recibos con correlativo por serie: B001-0001, B001-0002…
 */
class ReceiptNumberGenerator
{
    public function series(): string
    {
        return (string) config('benya.receipt_series', 'B001');
    }

    public function nextSequence(?string $series = null): int
    {
        $series ??= $this->series();

        $last = Receipt::query()
            ->where('series', $series)
            ->lockForUpdate()
            ->max('sequence');

        return ((int) $last) + 1;
    }

    public function format(string $series, int $sequence): string
    {
        return sprintf('%s-%04d', $series, $sequence);
    }

    public function issue(User $client, string $concept, float $amount, PaymentMethod $method, mixed $issuedAt = null): Receipt
    {
        return DB::transaction(function () use ($client, $concept, $amount, $method, $issuedAt): Receipt {
            $series = $this->series();
            $sequence = $this->nextSequence($series);

            return Receipt::query()->create([
                'user_id' => $client->id,
                'series' => $series,
                'sequence' => $sequence,
                'number' => $this->format($series, $sequence),
                'concept' => $concept,
                'amount' => round($amount, 2),
                'payment_method' => $method,
                'issued_at' => $issuedAt ?? today(),
            ]);
        });
    }
}
