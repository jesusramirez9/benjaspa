<?php

namespace App\Models;

use Database\Factories\ClientPackageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $service_id
 * @property int $total_sessions
 * @property int $used_sessions
 * @property string $price_paid
 * @property Carbon $purchased_at
 * @property-read Service $service
 * @property-read User $user
 */
class ClientPackage extends Model
{
    /** @use HasFactory<ClientPackageFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'total_sessions' => 'integer',
            'used_sessions' => 'integer',
            'price_paid' => 'decimal:2',
            'purchased_at' => 'date',
        ];
    }

    public function remaining(): int
    {
        return max(0, $this->total_sessions - $this->used_sessions);
    }

    public function percent(): int
    {
        return $this->total_sessions > 0 ? (int) round($this->used_sessions / $this->total_sessions * 100) : 0;
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
