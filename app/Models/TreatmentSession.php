<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $service_id
 * @property int|null $client_package_id
 * @property int|null $staff_id
 * @property bool $is_free
 * @property Carbon $performed_at
 */
class TreatmentSession extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_free' => 'boolean',
            'performed_at' => 'datetime',
        ];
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

    /** @return BelongsTo<ClientPackage, $this> */
    public function clientPackage(): BelongsTo
    {
        return $this->belongsTo(ClientPackage::class);
    }

    /** @return BelongsTo<User, $this> */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /** @return HasOne<Measurement, $this> */
    public function measurement(): HasOne
    {
        return $this->hasOne(Measurement::class);
    }
}
