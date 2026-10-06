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

    public static function getWhatsAppNumber(): string
    {
        $num = static::get('contact_whatsapp', '923117263637');
        $cleaned = preg_replace('/[^0-9]/', '', (string)$num);
        if (str_starts_with($cleaned, '03') && strlen($cleaned) === 11) {
            $cleaned = '92' . substr($cleaned, 1);
        }
        return $cleaned ?: '923117263637';
    }

    public static function getWhatsAppLink(string $message = ''): string
    {
        $number = static::getWhatsAppNumber();
        if ($message !== '') {
            return 'https://wa.me/' . $number . '?text=' . urlencode($message);
        }
        return 'https://wa.me/' . $number;
    }
}
