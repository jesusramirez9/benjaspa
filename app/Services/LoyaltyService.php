<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Enums\PaymentMethod;
use App\Models\ClientPackage;
use App\Models\ClientProfile;
use App\Models\Measurement;
use App\Models\Service;
use App\Models\TreatmentSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Reglas de Club Benja: sellos, sesión de regalo, consumo de paquetes,
 * recibos, medidas y cierre de la cita del día.
 */
class LoyaltyService
{
    public function __construct(private ReceiptNumberGenerator $receipts) {}

    /**
     * Registra una sesión realizada.
     *
     * @param  array{waist?: float|string|null, abdomen?: float|string|null, weight?: float|string|null, amount?: float|string|null, payment_method?: string|null}  $data
     */
    public function registerSession(User $client, Service $service, array $data = [], ?User $staff = null): TreatmentSession
    {
        return DB::transaction(function () use ($client, $service, $data, $staff): TreatmentSession {
            /** @var ClientProfile $profile */
            $profile = ClientProfile::query()->where('user_id', $client->id)->lockForUpdate()->firstOrFail();

            $isFree = $profile->stamps >= config('benya.stamps_for_gift');
            $package = null;

            if ($isFree) {
                $profile->stamps = 0;

                $this->receipts->issue(
                    $client,
                    $service->name.' · Sesión de regalo Club Benja',
                    0,
                    PaymentMethod::Club,
                );
            } else {
                $profile->stamps = min(config('benya.stamps_for_gift'), $profile->stamps + 1);

                $package = ClientPackage::query()
                    ->where('user_id', $client->id)
                    ->where('service_id', $service->id)
                    ->whereColumn('used_sessions', '<', 'total_sessions')
                    ->orderBy('purchased_at')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                $package?->increment('used_sessions');

                $amount = (float) ($data['amount'] ?? 0);

                if ($amount > 0) {
                    $this->receipts->issue(
                        $client,
                        $service->name.' · sesión',
                        $amount,
                        $this->paymentMethod($data['payment_method'] ?? null),
                    );
                }
            }

            $profile->save();

            $session = TreatmentSession::query()->create([
                'user_id' => $client->id,
                'service_id' => $service->id,
                'client_package_id' => $package?->id,
                'staff_id' => $staff?->id,
                'is_free' => $isFree,
                'performed_at' => now(),
            ]);

            $this->recordMeasurements($client, $session, $data);

            $client->appointments()
                ->where('service_id', $service->id)
                ->whereDate('date', today())
                ->whereIn('status', AppointmentStatus::upcoming())
                ->update(['status' => AppointmentStatus::Done]);

            return $session;
        });
    }

    /**
     * Vende un paquete: lo asigna a la clienta y emite el recibo.
     */
    public function sellPackage(User $client, Service $service, PaymentMethod $method = PaymentMethod::Yape): ClientPackage
    {
        return DB::transaction(function () use ($client, $service, $method): ClientPackage {
            $package = ClientPackage::query()->create([
                'user_id' => $client->id,
                'service_id' => $service->id,
                'total_sessions' => $service->sessions,
                'used_sessions' => 0,
                'price_paid' => $service->price,
                'purchased_at' => today(),
            ]);

            $this->receipts->issue(
                $client,
                $service->name.' · '.$service->sessions.' sesiones',
                (float) $service->price,
                $method,
            );

            return $package;
        });
    }

    /**
     * Si se ingresó alguna medida guarda un registro; las vacías heredan la última.
     *
     * @param  array<string, mixed>  $data
     */
    private function recordMeasurements(User $client, TreatmentSession $session, array $data): void
    {
        $fields = ['waist', 'abdomen', 'weight'];
        $given = array_filter(
            array_intersect_key($data, array_flip($fields)),
            fn ($v) => $v !== null && $v !== '',
        );

        if ($given === []) {
            return;
        }

        $last = Measurement::query()
            ->where('user_id', $client->id)
            ->orderByDesc('measured_at')
            ->orderByDesc('id')
            ->first();

        $values = [];
        foreach ($fields as $field) {
            $values[$field] = isset($given[$field]) ? (float) $given[$field] : $last?->{$field};
        }

        Measurement::query()->create([
            'user_id' => $client->id,
            'treatment_session_id' => $session->id,
            'measured_at' => today(),
            ...$values,
        ]);
    }

    private function paymentMethod(?string $value): PaymentMethod
    {
        // "Incluido en paquete" con monto cobrado se registra como efectivo.
        return PaymentMethod::tryFrom((string) $value) ?? PaymentMethod::Cash;
    }
}
