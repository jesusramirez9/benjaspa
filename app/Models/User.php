<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property Role $role
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read ClientProfile|null $profile
 */
#[Fillable(['name', 'email', 'password', 'phone', 'role'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function isClient(): bool
    {
        return $this->role === Role::Client;
    }

    public function isStaff(): bool
    {
        return $this->role->isStaff();
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    /**
     * Ruta de inicio según el rol.
     */
    public function homePath(): string
    {
        return $this->isStaff() ? route('panel.agenda') : route('client.dashboard');
    }

    public function firstName(): string
    {
        return Str::before(trim($this->name), ' ') ?: $this->name;
    }

    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    /**
     * Número para WhatsApp (con prefijo 51) en notificaciones.
     */
    public function routeNotificationForWhatsApp(): ?string
    {
        return $this->phone;
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeClients(Builder $query): void
    {
        $query->where('role', Role::Client);
    }

    /** @return HasOne<ClientProfile, $this> */
    public function profile(): HasOne
    {
        return $this->hasOne(ClientProfile::class);
    }

    /** @return HasMany<ClientPackage, $this> */
    public function packages(): HasMany
    {
        return $this->hasMany(ClientPackage::class);
    }

    /** @return HasMany<Appointment, $this> */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /** @return HasMany<TreatmentSession, $this> */
    public function treatmentSessions(): HasMany
    {
        return $this->hasMany(TreatmentSession::class);
    }

    /** @return HasMany<Measurement, $this> */
    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    /** @return HasMany<Receipt, $this> */
    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    /** @return HasMany<Coupon, $this> */
    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }

    /** @return HasMany<GiftCard, $this> */
    public function giftCards(): HasMany
    {
        return $this->hasMany(GiftCard::class, 'recipient_user_id');
    }

    /**
     * Paquete activo: el primero (más antiguo) con sesiones restantes.
     */
    public function activePackage(?int $serviceId = null): ?ClientPackage
    {
        return $this->packages()
            ->with('service')
            ->whereColumn('used_sessions', '<', 'total_sessions')
            ->when($serviceId, fn (Builder $q) => $q->where('service_id', $serviceId))
            ->orderBy('purchased_at')
            ->orderBy('id')
            ->first();
    }

    public function nextAppointment(): ?Appointment
    {
        return $this->appointments()
            ->upcoming()
            ->with('service')
            ->first();
    }
}
