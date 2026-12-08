<?php

namespace App\Support;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Ajustes y servicios de la landing, cacheados en "site.settings".
 */
class SiteSettings
{
    public const CACHE_KEY = 'site.settings';

    /**
     * @return array{settings: array<string, string|null>, services: array<string, array<string, mixed>>}
     */
    public static function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            $settings = config('benya.default_settings');

            if (Schema::hasTable('settings')) {
                $settings = array_merge($settings, Setting::query()->pluck('value', 'key')->all());
            }

            $services = Schema::hasTable('services')
                ? Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Service $s) => [$s->key => [
                    'id' => $s->id,
                    'key' => $s->key,
                    'name' => $s->name,
                    'label' => $s->label,
                    'title' => $s->title,
                    'subtitle' => $s->subtitle,
                    'category' => $s->category->value,
                    'sessions' => $s->sessions,
                    'price' => (float) $s->price,
                    'regular_price' => $s->regular_price !== null ? (float) $s->regular_price : null,
                    'description' => $s->description,
                    'includes' => $s->includes ?? [],
                    'zones' => $s->zones ?? [],
                    'technology' => $s->technology,
                    'is_package' => $s->is_package,
                    'is_active' => $s->is_active,
                ]])->all()
                : [];

            return ['settings' => $settings, 'services' => $services];
        });
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = self::all()['settings'][$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    public static function enabled(string $key): bool
    {
        return (bool) (int) (self::all()['settings'][$key] ?? 0);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function service(string $key): ?array
    {
        return self::all()['services'][$key] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function services(): array
    {
        return self::all()['services'];
    }

    public static function price(string $key): float
    {
        if ($key === 'facial_regular') {
            return (float) (self::service('facial')['regular_price'] ?? config('benya.default_prices.facial_regular'));
        }

        return (float) (self::service($key)['price'] ?? config("benya.default_prices.$key", 0));
    }

    public static function packsFrom(): float
    {
        $prices = collect(self::services())->where('category', 'pack')->pluck('price');

        return (float) ($prices->min() ?? 0);
    }

    public static function imagePath(string $slot): ?string
    {
        return self::get("image_$slot");
    }

    public static function imageUrl(string $slot): string
    {
        $path = self::imagePath($slot);

        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return asset(config("benya.images.$slot.default", 'img/lipo.webp'));
    }

    /**
     * Redes sociales configuradas (nombre => URL).
     *
     * @return array<string, string>
     */
    public static function socials(): array
    {
        return array_filter([
            'Instagram' => self::get('instagram_url'),
            'Facebook' => self::get('facebook_url'),
            'TikTok' => self::get('tiktok_url'),
        ]);
    }

    /**
     * Razón social a mostrar en documentos legales.
     */
    public static function businessName(): string
    {
        return self::get('business_name', 'Benja Spa');
    }

    public static function whatsapp(): string
    {
        return Phone::digits(self::get('whatsapp_primary', config('benya.default_settings.whatsapp_primary')));
    }

    public static function mapSrc(): ?string
    {
        $address = self::get('address');

        if (! $address) {
            return null;
        }

        return 'https://www.google.com/maps?q='.rawurlencode(trim($address.' '.self::get('address_reference', ''))).'&output=embed';
    }
}
