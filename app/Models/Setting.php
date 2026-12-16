<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /** Settings that hold structured data (repeaters) and are stored as JSON. */
    public const JSON_KEYS = ['stats', 'hero_messages'];

    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        if (in_array($key, self::JSON_KEYS, true) || is_array($value)) {
            $value = json_encode(array_values((array) $value), JSON_UNESCAPED_UNICODE);
        }

        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('site_settings');
    }

    /** @return array<string, mixed> */
    public static function allCached(): array
    {
        return Cache::remember('site_settings', 3600, function () {
            $settings = static::query()->pluck('value', 'key')->all();

            foreach (self::JSON_KEYS as $key) {
                if (isset($settings[$key]) && is_string($settings[$key])) {
                    $settings[$key] = json_decode($settings[$key], true) ?: [];
                }
            }

            return $settings;
        });
    }

    /**
     * A bilingual setting: `<key>_en` on the English site when filled, else `<key>`.
     */
    public static function tr(array $settings, string $key, ?string $default = null): ?string
    {
        if (app()->getLocale() === 'en' && filled($settings[$key . '_en'] ?? null)) {
            return $settings[$key . '_en'];
        }

        return filled($settings[$key] ?? null) ? $settings[$key] : $default;
    }
}
