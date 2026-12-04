<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;


class RiskSetting extends Model
{
    public const CACHE_KEY = 'risk_settings.resolved';

    protected $fillable = [
        'user_id',
        'overall_weight_disruption',
        'overall_weight_cost',
        'recommendation_threshold',
        'high_threshold',
        'regression_low_threshold',
        'regression_high_threshold',
        'remarks',
    ];

    protected $casts = [
        'overall_weight_disruption' => 'float',
        'overall_weight_cost'       => 'float',
        'recommendation_threshold'  => 'integer',
        'high_threshold'            => 'integer',
        'regression_low_threshold'  => 'float',
        'regression_high_threshold' => 'float',
    ];


    public const VALUE_FIELDS = [
        'overall_weight_disruption',
        'overall_weight_cost',
        'recommendation_threshold',
        'high_threshold',
        'regression_low_threshold',
        'regression_high_threshold',
    ];

    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget(self::CACHE_KEY));
        static::deleted(fn() => Cache::forget(self::CACHE_KEY));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function latestVersion(): ?self
    {
        return static::query()->latest('id')->first();
    }

    public static function defaults(): array
    {
        return [
            'overall_weight_disruption' => config('risk.overall_weights.disruption'),
            'overall_weight_cost'       => config('risk.overall_weights.cost'),
            'recommendation_threshold'  => config('risk.recommendation_threshold'),
            'high_threshold'            => config('risk.high_threshold'),
            'regression_low_threshold'  => config('regression.thresholds.low'),
            'regression_high_threshold' => config('regression.thresholds.high'),
        ];
    }

    public static function resolved(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $row = static::latestVersion();
            $v   = $row ? $row->only(self::VALUE_FIELDS) : static::defaults();

            return [
                'version'   => $row?->id,
                'overall_weights' => [
                    'disruption' => (float) $v['overall_weight_disruption'],
                    'cost'       => (float) $v['overall_weight_cost'],
                ],
                'recommendation_threshold' => (int) $v['recommendation_threshold'],
                'high_threshold'           => (int) $v['high_threshold'],
                'regression_thresholds' => [
                    'low'  => (float) $v['regression_low_threshold'],
                    'high' => (float) $v['regression_high_threshold'],
                ],
                'model_weights'            => RiskWeight::resolved()['weights'],
            ];
        });
    }
}
