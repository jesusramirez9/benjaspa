<?php

namespace App\Models;

use App\Enums\ComplaintStatus;
use App\Enums\ComplaintType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Hoja del Libro de Reclamaciones virtual.
 *
 * @property int $id
 * @property string|null $code
 * @property string $name
 * @property string $document_type
 * @property string $document_number
 * @property string $address
 * @property string|null $phone
 * @property string $email
 * @property bool $is_minor
 * @property string|null $guardian_name
 * @property string $item_type
 * @property string|null $amount
 * @property string $item_description
 * @property ComplaintType $type
 * @property string $detail
 * @property string $request
 * @property ComplaintStatus $status
 * @property string|null $response
 * @property Carbon|null $responded_at
 * @property int|null $responded_by
 * @property Carbon $created_at
 */
class Complaint extends Model
{
    public const DOCUMENT_TYPES = ['DNI' => 'DNI', 'CE' => 'Carné de extranjería', 'PAS' => 'Pasaporte', 'RUC' => 'RUC'];

    public const ITEM_TYPES = ['service' => 'Servicio', 'product' => 'Producto'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => ComplaintType::class,
            'status' => ComplaintStatus::class,
            'is_minor' => 'boolean',
            'amount' => 'decimal:2',
            'responded_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Correlativo por año a partir del id: R-2026-000001.
        static::created(function (Complaint $complaint): void {
            $complaint->forceFill([
                'code' => sprintf('R-%s-%06d', $complaint->created_at->format('Y'), $complaint->id),
            ])->saveQuietly();
        });
    }

    /** @return BelongsTo<User, $this> */
    public function respondedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    /**
     * Fecha límite de respuesta: 15 días hábiles (no cuenta sábados ni domingos).
     */
    public function dueDate(): Carbon
    {
        return Carbon::parse($this->created_at)->addWeekdays((int) config('benya.complaint_response_days', 15));
    }

    public function isOverdue(): bool
    {
        return $this->status === ComplaintStatus::Pending && now()->greaterThan($this->dueDate()->endOfDay());
    }

    public function documentLabel(): string
    {
        return (self::DOCUMENT_TYPES[$this->document_type] ?? $this->document_type).' '.$this->document_number;
    }

    public function itemTypeLabel(): string
    {
        return self::ITEM_TYPES[$this->item_type] ?? $this->item_type;
    }
}
