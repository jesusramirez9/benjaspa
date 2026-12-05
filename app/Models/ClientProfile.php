<?php

namespace App\Models;

use Database\Factories\ClientProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $stamps
 * @property string $referral_code
 * @property int|null $referred_by
 * @property int $referrals_count
 * @property bool $reminders_enabled
 * @property Carbon|null $birthday
 * @property-read User $user
 */
class ClientProfile extends Model
{
    /** @use HasFactory<ClientProfileFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'stamps' => 'integer',
            'referrals_count' => 'integer',
            'reminders_enabled' => 'boolean',
            'birthday' => 'date',
        ];
    }

    public function hasGiftSession(): bool
    {
        return $this->stamps >= config('benya.stamps_for_gift');
    }

    public function stampsLeft(): int
    {
        return max(0, config('benya.stamps_for_gift') - $this->stamps);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }
}
