<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever("setting_{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting !== null ? $setting->value : $default;
        });
    }

    public static function set(string $key, $value, string $group = 'general'): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        Cache::forget("setting_{$key}");
        Cache::forget('settings_all_grouped');

        return $setting;
    }

    public static function getAllGrouped(): array
    {
        return Cache::rememberForever('settings_all_grouped', function () {
            return static::all()->groupBy('group')->mapWithKeys(function ($items, $group) {
                return [$group => $items->pluck('value', 'key')->toArray()];
            })->toArray();
        });
    }
}
