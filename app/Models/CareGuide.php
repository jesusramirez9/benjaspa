<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $technology
 * @property array<int, string> $items
 * @property array<int, int>|null $service_ids
 * @property int $sort
 */
class CareGuide extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'service_ids' => 'array',
        ];
    }
}
