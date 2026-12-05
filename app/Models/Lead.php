<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string|null $coupon_code
 * @property string $source
 */
class Lead extends Model
{
    protected $guarded = ['id'];
}
