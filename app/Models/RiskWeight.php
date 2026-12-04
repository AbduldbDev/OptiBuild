<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


class RiskWeight extends Model
{
    public const CACHE_KEY = 'risk_weights.resolved';

    protected $fillable = [
        'user_id',
        'model',
        'category',
        'category_weight',
        'indicator',
        'indicator_weight',
        'version',
        'remarks',
    ];

    protected $casts = [
        'category_weight'  => 'float',
        'indicator_weight' => 'float',
        'version'          => 'integer',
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

    /**
     * Get the latest version number.
     */
    public static function latestVersion(): int
    {
        return static::query()->max('version') ?? 0;
    }

    /**
     * Get all weights for a specific version.
     */
    public static function getVersion(int $version): array
    {
        $weights = static::where('version', $version)->get();

        return static::formatWeights($weights);
    }

    /**
     * Get the latest weights.
     */
    public static function getLatest(): array
    {
        $version = static::latestVersion();

        if ($version === 0) {
            return static::getDefaults();
        }

        return static::getVersion($version);
    }

    /**
     * Format weights collection into the expected structure.
     */
    protected static function formatWeights($weights): array
    {
        $formatted = [];

        foreach ($weights as $weight) {
            $model = $weight->model;
            $category = $weight->category;
            $indicator = $weight->indicator;

            if (!isset($formatted[$model][$category])) {
                $formatted[$model][$category] = [
                    'weight' => $weight->category_weight,
                    'indicators' => [],
                ];
            }

            $formatted[$model][$category]['indicators'][$indicator] = $weight->indicator_weight;
        }

        return $formatted;
    }

    /**
     * Get default weights from config.
     */
    public static function getDefaults(): array
    {
        $defaults = [];

        foreach (config('risk.models') as $model => $definition) {
            foreach ($definition['categories'] as $category => $catData) {
                $defaults[$model][$category] = [
                    'weight' => $catData['weight'],
                    'indicators' => $catData['indicators'],
                ];
            }
        }

        return $defaults;
    }

    /**
     * Create a new version of weights.
     */
    public static function createVersion(array $weights, ?int $userId = null, ?string $remarks = null): int
    {
        $newVersion = static::latestVersion() + 1;

        DB::transaction(function () use ($weights, $newVersion, $userId, $remarks) {
            foreach ($weights as $model => $categories) {
                foreach ($categories as $category => $data) {
                    $categoryWeight = $data['weight'];

                    foreach ($data['indicators'] as $indicator => $indicatorWeight) {
                        static::create([
                            'user_id'          => $userId,
                            'model'            => $model,
                            'category'         => $category,
                            'category_weight'  => $categoryWeight,
                            'indicator'        => $indicator,
                            'indicator_weight' => $indicatorWeight,
                            'version'          => $newVersion,
                            'remarks'          => $remarks,
                        ]);
                    }
                }
            }
        });

        return $newVersion;
    }

    /**
     * Get resolved weights with caching.
     */
    public static function resolved(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $version = static::latestVersion();

            return [
                'version' => $version,
                'weights' => $version > 0 ? static::getLatest() : static::getDefaults(),
            ];
        });
    }

    /**
     * Build normalized weights from input data.
     */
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
}
