<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('shopnova_settings_all', 3600, function () {
            return static::all()->keyBy('key')->map(fn ($s) => [
                'value' => $s->value,
                'type' => $s->type,
            ])->toArray();
        });

        if (!isset($settings[$key])) {
            return $default;
        }

        $item = $settings[$key];

        return match ($item['type']) {
            'boolean' => filter_var($item['value'], FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $item['value'],
            'json' => json_decode((string) $item['value'], true),
            default => $item['value'],
        };
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', string $type = 'text'): void
    {
        $stored = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => json_encode($value),
            default => (string) $value,
        };

        static::updateOrCreate(
            ['key' => $key],
            ['group' => $group, 'value' => $stored, 'type' => $type]
        );

        Cache::forget('shopnova_settings_all');
    }
}
