<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;


class RiskCap extends Model
{
    public const CACHE_KEY = 'risk_caps.resolved';

    protected $fillable = [
        'key',
        'label',
        'description',
        'unit',
        'value'
    ];

    protected $casts = [
        'value' => 'float',
    ];

    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget(self::CACHE_KEY));
        static::deleted(fn() => Cache::forget(self::CACHE_KEY));
    }

    public static function resolved(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::query()->pluck('value', 'key')
                ->map(fn($v) => (float) $v)
                ->all();
        });
    }
}
