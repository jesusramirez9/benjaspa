<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $client_name
 * @property string $treatment
 * @property string $quote
 * @property string|null $photo_path
 * @property int $rating
 * @property bool $is_published
 * @property int $sort
 */
class Testimonial extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'rating' => 'integer'];
    }
}
