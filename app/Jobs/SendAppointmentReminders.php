<?php

namespace App\Jobs;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Notifications\AppointmentReminder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Se ejecuta cada hora: envía el recordatorio de las citas que empiezan en
 * las próximas 24 horas a las clientas con recordatorios activados.
 */
class SendAppointmentReminders implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $now = now();
        $limit = $now->copy()->addDay();

        Appointment::query()
            ->with(['user.profile', 'service'])
            ->whereNotNull('user_id')
            ->whereNull('reminded_at')
            ->whereIn('status', AppointmentStatus::upcoming())
            ->whereDate('date', '>=', $now->toDateString())
            ->whereDate('date', '<=', $limit->toDateString())
            ->whereHas('user.profile', fn (Builder $q) => $q->where('reminders_enabled', true))
            ->get()
            ->filter(fn (Appointment $a) => $a->startsAt()->between($now, $limit))
            ->each(function (Appointment $appointment): void {
                $appointment->user->notify(new AppointmentReminder($appointment));
                $appointment->forceFill(['reminded_at' => now()])->save();
            });
    }
}
