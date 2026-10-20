<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

/**
 * Append-only settings history. The row with the highest id is the active one.
 * Each version holds the scalar settings AND the category/indicator weights.
 */
class RiskSetting extends Model
{
    public const CACHE_KEY = 'risk_settings.resolved';

    protected $fillable = [
        'user_id',
        'r_squared_disruption',
        'r_squared_cost',
        'r_squared_strong',
        'r_squared_moderate',
        'overall_weight_disruption',
        'overall_weight_cost',
        'recommendation_threshold',
        'high_threshold',
        'model_weights',
        'remarks',
    ];

    protected $casts = [
        'r_squared_disruption'      => 'float',
        'r_squared_cost'            => 'float',
        'r_squared_strong'          => 'float',
        'r_squared_moderate'        => 'float',
        'overall_weight_disruption' => 'float',
        'overall_weight_cost'       => 'float',
        'recommendation_threshold'  => 'integer',
        'high_threshold'            => 'integer',
        'model_weights'             => 'array',
    ];


    public const VALUE_FIELDS = [
        'r_squared_disruption',
        'r_squared_cost',
        'r_squared_strong',
        'r_squared_moderate',
        'overall_weight_disruption',
        'overall_weight_cost',
        'recommendation_threshold',
        'high_threshold',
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

    public static function buildWeights(?array $source = null): array
    {
        $out = [];

        foreach (config('risk.models') as $model => $definition) {
            foreach ($definition['categories'] as $cat => $c) {
                $out[$model][$cat] = [
                    'weight'     => round((float) ($source[$model][$cat]['weight'] ?? $c['weight']), 4),
                    'indicators' => [],
                ];

                foreach ($c['indicators'] as $indicator => $default) {
                    $out[$model][$cat]['indicators'][$indicator] = round(
                        (float) ($source[$model][$cat]['indicators'][$indicator] ?? $default),
                        4
                    );
                }
            }
        }

        return $out;
    }

    public static function defaults(): array
    {
        return [
            'r_squared_disruption'      => config('risk.r_squared.disruption'),
            'r_squared_cost'            => config('risk.r_squared.cost'),
            'r_squared_strong'          => config('risk.r_squared_thresholds.strong'),
            'r_squared_moderate'        => config('risk.r_squared_thresholds.moderate'),
            'overall_weight_disruption' => config('risk.overall_weights.disruption'),
            'overall_weight_cost'       => config('risk.overall_weights.cost'),
            'recommendation_threshold'  => config('risk.recommendation_threshold'),
            'high_threshold'            => config('risk.high_threshold'),
            'model_weights'             => static::buildWeights(),
        ];
    }

    public static function resolved(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $row = static::latestVersion();
            $v   = $row ? $row->only(self::VALUE_FIELDS) : static::defaults();

            return [
                'version'   => $row?->id,
                'r_squared' => [
                    'disruption' => (float) $v['r_squared_disruption'],
                    'cost'       => (float) $v['r_squared_cost'],
                ],
                'r_squared_thresholds' => [
                    'strong'   => (float) $v['r_squared_strong'],
                    'moderate' => (float) $v['r_squared_moderate'],
                ],
                'overall_weights' => [
                    'disruption' => (float) $v['overall_weight_disruption'],
                    'cost'       => (float) $v['overall_weight_cost'],
                ],
                'recommendation_threshold' => (int) $v['recommendation_threshold'],
                'high_threshold'           => (int) $v['high_threshold'],
                'model_weights'            => static::buildWeights($row?->model_weights),
            ];
        });
    }
}
