<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Support\Fmt;
use App\Support\WhatsAppLink;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $user_id
 * @property int $service_id
 * @property string|null $guest_name
 * @property string|null $guest_phone
 * @property Carbon $date
 * @property string $time
 * @property AppointmentStatus $status
 * @property string|null $notes
 * @property Carbon|null $reminded_at
 * @property-read User|null $user
 * @property-read Service $service
 */
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'status' => AppointmentStatus::class,
            'reminded_at' => 'datetime',
        ];
    }

    /**
     * Citas futuras (desde hoy) aún vigentes, ordenadas por fecha y hora.
     *
     * @param  Builder<Appointment>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('date', '>=', today())
            ->whereIn('status', AppointmentStatus::upcoming())
            ->orderBy('date')
            ->orderBy('time');
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->date->format('Y-m-d').' '.$this->time);
    }

    /**
     * Texto del recordatorio de WhatsApp.
     */
    public function reminderText(): string
    {
        $first = Str::before(trim($this->clientName()), ' ');

        return "Hola {$first}, te recordamos tu sesión en Benja Spa el ".Fmt::dateLong($this->date)
            ." a las {$this->time} ({$this->service->name}). Responde SÍ para confirmar. #BenjaSpaPiensaEnTi";
    }

    public function reminderLink(): string
    {
        return WhatsAppLink::to($this->clientPhone(), $this->reminderText());
    }

    public function clientName(): string
    {
        return $this->user->name ?? $this->guest_name ?? 'Clienta';
    }

    public function clientPhone(): ?string
    {
        return $this->user->phone ?? $this->guest_phone;
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
