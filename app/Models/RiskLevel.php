<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskLevel extends Model
{
    public const COLORS = [
        'emerald' => 'Green',
        'lime'    => 'Light green',
        'amber'   => 'Yellow',
        'orange'  => 'Orange',
        'red'     => 'Red',
        'sky'     => 'Blue',
        'gray'    => 'Gray',
    ];

    protected $guarded = ['id'];
    protected $casts = ['max_score' => 'integer'];

    public static function resolved(): array
    {
        try {
            $rows = static::query()->orderBy('max_score')->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(fn($l) => [
                    'max'            => $l->max_score,
                    'label'          => $l->label,
                    'interpretation' => $l->interpretation,
                    'summary'        => $l->summary,
                ])->all();
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return collect(config('risk.levels'))->map(fn($l) => $l + [
            'summary' => config('risk.summaries.' . $l['label']),
        ])->all();
    }

    public static function colorMap(): array
    {
        try {
            return static::query()->pluck('color', 'label')->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
