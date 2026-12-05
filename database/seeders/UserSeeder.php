<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\InquiryStatus;
use App\Enums\PaymentMethod;
use App\Enums\Role;
use App\Models\Appointment;
use App\Models\ClientPackage;
use App\Models\ClientProfile;
use App\Models\Coupon;
use App\Models\GiftCard;
use App\Models\Inquiry;
use App\Models\Measurement;
use App\Models\Receipt;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(['email' => 'spa@benyaspa.pe'], [
            'name' => 'Personal Benya Spa',
            'password' => 'admin123',
            'role' => Role::Admin,
            'phone' => '51949836018',
            'email_verified_at' => now(),
        ]);

        User::query()->updateOrCreate(['email' => 'recepcion@benyaspa.pe'], [
            'name' => 'Recepción Benya Spa',
            'password' => 'staff123',
            'role' => Role::Staff,
            'email_verified_at' => now(),
        ]);

        $s = Service::query()->pluck('id', 'key');
        $series = config('benya.receipt_series');

        // María López — paquete Liporeductor 6/10, 7 sellos, progreso de medidas.
        $maria = $this->client('María López', 'maria@correo.com', '51987654321', [
            'stamps' => 7, 'referral_code' => 'MARIA-B7K', 'referrals_count' => 1, 'reminders_enabled' => true,
        ]);
        ClientPackage::query()->create(['user_id' => $maria->id, 'service_id' => $s['lipo'], 'total_sessions' => 10, 'used_sessions' => 6, 'price_paid' => 299, 'purchased_at' => today()->subDays(21)]);
        $this->appointment($maria, $s['lipo'], 4, '10:00', AppointmentStatus::Confirmed);
        $this->appointment($maria, $s['lipo'], 7, '10:00', AppointmentStatus::Confirmed);
        foreach ([[21, 82, 94, 68.5], [17, 81.2, 93, 68.1], [14, 80.3, 91.8, 67.6], [10, 79.2, 90.5, 67.2], [7, 78.5, 89.6, 66.9], [3, 77.6, 88.4, 66.3]] as [$ago, $w, $a, $kg]) {
            Measurement::query()->create(['user_id' => $maria->id, 'waist' => $w, 'abdomen' => $a, 'weight' => $kg, 'measured_at' => today()->subDays($ago)]);
        }
        $this->receipt($maria, $series, 124, 21, 'Liporeductor Intensivo · 10 sesiones', 299, PaymentMethod::Yape);
        $this->receipt($maria, $series, 133, 7, 'Facial Glow', 129, PaymentMethod::Plin);
        Coupon::query()->create(['user_id' => $maria->id, 'code' => 'BENYA10', 'description' => '10% en tu primera cita', 'discount_type' => 'percent', 'value' => 10, 'used_at' => today()->subDays(21)]);
        Coupon::query()->create(['user_id' => $maria->id, 'code' => 'AMIGA-LUCIA', 'description' => '1 sesión extra por referir a Lucía', 'discount_type' => 'session', 'value' => 1]);
        GiftCard::query()->create(['code' => 'GC-2048', 'amount' => 100, 'purchaser_name' => 'Ana', 'recipient_user_id' => $maria->id]);

        // Rosa Quispe — Pack 03 2/7.
        $rosa = $this->client('Rosa Quispe', 'rosa@correo.com', '51912345678', [
            'stamps' => 2, 'referral_code' => 'ROSA-Q2M', 'reminders_enabled' => true,
        ]);
        ClientPackage::query()->create(['user_id' => $rosa->id, 'service_id' => $s['pack3'], 'total_sessions' => 7, 'used_sessions' => 2, 'price_paid' => 380, 'purchased_at' => today()->subDays(5)]);
        $this->appointment($rosa, $s['pack3'], 1, '16:00', AppointmentStatus::Pending);
        $this->receipt($rosa, $series, 137, 5, 'Pack Reductor 03 · 7 sesiones', 380, PaymentMethod::Cash);
        Coupon::query()->create(['user_id' => $rosa->id, 'code' => 'BENYA10', 'description' => '10% en tu primera cita', 'discount_type' => 'percent', 'value' => 10, 'used_at' => today()->subDays(5)]);

        // Carla Mendoza — sin paquete, cita de maquillaje por confirmar.
        $carla = $this->client('Carla Mendoza', 'carla@correo.com', '51998877665', [
            'stamps' => 0, 'referral_code' => 'CARLA-T4P', 'reminders_enabled' => false,
        ]);
        $this->appointment($carla, $s['makeup2'], 15, '15:00', AppointmentStatus::Pending);
        Coupon::query()->create(['user_id' => $carla->id, 'code' => 'BENYA10', 'description' => '10% en tu primera cita', 'discount_type' => 'percent', 'value' => 10]);

        // Consultas de ejemplo.
        Inquiry::query()->create([
            'name' => 'Lucía Torres', 'phone' => '51955111222', 'email' => 'lucia@correo.com',
            'service_label' => 'Liporeductor Intensivo (10 sesiones)',
            'message' => 'Hola, ¿cuántas sesiones necesitaría para ver resultados en abdomen? ¿Atienden los domingos?',
            'status' => InquiryStatus::New, 'created_at' => now()->subDay()->setTime(18, 22),
        ]);
        Inquiry::query()->create([
            'name' => 'Andrea Salas', 'phone' => '51966333444', 'email' => null,
            'service_label' => 'Maquillaje + Peinado Básico',
            'message' => 'Quisiera reservar maquillaje y peinado para el 20 de diciembre a las 5 pm, somos 2 personas.',
            'status' => InquiryStatus::Answered, 'created_at' => now()->subDays(2)->setTime(10, 5),
        ]);
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    private function client(string $name, string $email, string $phone, array $profile): User
    {
        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => 'benya123',
            'role' => Role::Client,
            'email_verified_at' => now(),
        ]);

        ClientProfile::query()->create(['user_id' => $user->id, ...$profile]);

        return $user;
    }

    private function appointment(User $user, int $serviceId, int $inDays, string $time, AppointmentStatus $status): void
    {
        Appointment::query()->create([
            'user_id' => $user->id,
            'service_id' => $serviceId,
            'date' => today()->addDays($inDays),
            'time' => $time,
            'status' => $status,
        ]);
    }

    private function receipt(User $user, string $series, int $sequence, int $daysAgo, string $concept, float $amount, PaymentMethod $method): void
    {
        Receipt::query()->create([
            'user_id' => $user->id,
            'series' => $series,
            'sequence' => $sequence,
            'number' => sprintf('%s-%04d', $series, $sequence),
            'concept' => $concept,
            'amount' => $amount,
            'payment_method' => $method,
            'issued_at' => today()->subDays($daysAgo),
        ]);
    }
}
