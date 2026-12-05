<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $treatment_session_id
 * @property string|null $waist
 * @property string|null $abdomen
 * @property string|null $weight
 * @property Carbon $measured_at
 */
class Measurement extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'waist' => 'decimal:1',
            'abdomen' => 'decimal:1',
            'weight' => 'decimal:1',
            'measured_at' => 'date',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<TreatmentSession, $this> */
    public function treatmentSession(): BelongsTo
    {
        return $this->belongsTo(TreatmentSession::class);
    }
}
