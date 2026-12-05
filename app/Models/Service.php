<?php

namespace App\Models;

use App\Enums\ServiceCategory;
use App\Support\SiteSettings;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $key
 * @property string $name
 * @property string $label
 * @property string|null $title
 * @property string|null $subtitle
 * @property ServiceCategory $category
 * @property int $sessions
 * @property string $price
 * @property string|null $regular_price
 * @property string|null $description
 * @property array<int, string>|null $includes
 * @property array<int, string>|null $zones
 * @property string|null $technology
 * @property string|null $image_path
 * @property bool $is_package
 * @property bool $is_active
 * @property int $sort
 */
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'category' => ServiceCategory::class,
            'price' => 'decimal:2',
            'regular_price' => 'decimal:2',
            'includes' => 'array',
            'zones' => 'array',
            'is_package' => 'boolean',
            'is_active' => 'boolean',
            'sessions' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => SiteSettings::flush());
        static::deleted(fn () => SiteSettings::flush());
    }

    /**
     * @param  Builder<Service>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    /**
     * @param  Builder<Service>  $query
     */
    public function scopePackages(Builder $query): void
    {
        $query->where('is_package', true);
    }

    /** @return HasMany<ClientPackage, $this> */
    public function clientPackages(): HasMany
    {
        return $this->hasMany(ClientPackage::class);
    }

    /** @return HasMany<Appointment, $this> */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
