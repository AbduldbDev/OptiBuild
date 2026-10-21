<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An editable recommendation shown when a risk category reaches Moderate or High.
 * A category + severity may have several active recommendations.
 */
class RiskRecommendation extends Model
{
    public const SEVERITIES = [
        'moderate' => 'Moderate (41-60%)',
        'high'     => 'High (above 60%)',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function categories(): array
    {
        $list = [];

        foreach (config('risk.models') as $model) {
            foreach ($model['categories'] as $key => $category) {
                $list[$key] = ['label' => $category['label'], 'model' => $model['label']];
            }
        }

        return $list;
    }

    public static function activeMap(): ?array
    {
        try {
            return static::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['category_key', 'severity', 'action'])
                ->groupBy(fn($r) => $r->category_key . '.' . $r->severity)
                ->map(fn($group) => $group->pluck('action')->all())
                ->all();
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}
