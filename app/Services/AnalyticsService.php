<?php

namespace App\Services;

use App\Models\RiskAssessment;
use App\Models\RiskLevel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Hex values for the Tailwind color names stored in risk_levels.color.
     * Which color a level gets still comes from the database — this only
     * translates the name into something ApexCharts can render.
     */
    protected const COLOR_HEX = [
        'emerald' => '#10b981',
        'lime'    => '#84cc16',
        'amber'   => '#f59e0b',
        'orange'  => '#f97316',
        'red'     => '#ef4444',
        'sky'     => '#0ea5e9',
        'gray'    => '#94a3b8',
    ];

    protected const NEUTRAL_HEX = '#94a3b8';

    protected const PRIMARY_HEX = '#2A5F9E';

    public function payload(User $user, array $filters): array
    {
        $isAdmin = $user->user_type === 'admin';
        [$from, $to] = $this->period($filters);

        $base = $this->scopedAssessments($isAdmin, $filters, $from, $to);

        $levels      = RiskLevel::query()->orderBy('max_score')->get();
        $levelOrder  = $levels->pluck('label')->all();
        $levelColors = RiskLevel::colorMap();
        // The two most severe configured levels (e.g. High + Very High) —
        // whatever exists in risk_levels, no fixed labels or count assumed.
        $elevated = $levels->count() > 1 ? $levels->slice(-2)->values()->pluck('label')->all() : $levelOrder;

        if (! $from) {
            // All-time range: start the trends at the first recorded assessment.
            $from = (clone $base)
                ->selectRaw('MIN(COALESCE(assessment_date, created_at)) as first')
                ->value('first');
            $from = $from ? Carbon::parse($from)->startOfDay() : Carbon::today();
        }

        $stats = $this->stats($base, $elevated);
        $total = (int) ($stats->assessments ?? 0);

        $trends = $this->monthlyTrends($base, $from, $to ?? Carbon::today());

        $charts = [];

        if ($total > 0) {
            $charts += $this->distributionCharts($base, $levelOrder, $levelColors);
            $charts += $this->trendCharts($trends);
            $charts += $this->factorCharts($base);
            $charts += $this->insightCharts($base, $isAdmin);
        }

        return [
            'scope'          => $isAdmin ? 'admin' : 'user',
            'empty'          => $total === 0,
            'total'          => $total,
            'elevatedLabels' => $elevated,
            'period'         => [
                'from'    => $from?->toDateString(),
                'to'      => $to?->toDateString(),
                'label'   => $this->periodLabel($filters, $from, $to),
            ],
            'stats' => [
                'users'              => $isAdmin ? User::count() : null,
                'all_time'           => $this->allTimeCount($isAdmin),
                'assessments'        => $total,
                'projects'           => (int) ($stats->projects ?? 0),
                'avg_disruption'     => $this->roundOrNull($stats->avg_disruption ?? null),
                'avg_cost'           => $this->roundOrNull($stats->avg_cost ?? null),
                'avg_overall'        => $this->roundOrNull($stats->avg_overall ?? null),
                'elevated'           => (int) ($stats->elevated_count ?? 0),
                'disruption_projects' => (int) ($stats->disruption_projects ?? 0),
                'cost_projects'      => (int) ($stats->cost_projects ?? 0),
                'last_at'            => $stats->last_at ? Carbon::parse($stats->last_at)->format('M d, Y') : null,
            ],
            'charts'  => $charts,
            'recent'  => $this->recentAssessments($base, $isAdmin),
            'options' => [
                'levels' => $levelOrder,
                'types'  => config('risk.options.project_type'),
                'locations' => config('risk.laguna_municipalities'),
            ],
        ];
    }

    // Scoping + filters

    /**
     * Assessments the user is authorized to see, narrowed by the filters.
     * Admin sees every record (system-wide); regular users only their own.
     */
    protected function scopedAssessments(bool $isAdmin, array $filters, ?Carbon $from, ?Carbon $to): Builder
    {
        $query = RiskAssessment::query();

        if (! $isAdmin) {
            $query->where('user_id', Auth::id());
        }

        // assessment_date is what the model was scored on; created_at is the
        // fallback for any legacy row without it.
        if ($from) {
            $query->whereRaw('COALESCE(assessment_date, created_at) >= ?', [$from->startOfDay()]);
        }

        if ($to) {
            $query->whereRaw('COALESCE(assessment_date, created_at) <= ?', [$to->endOfDay()]);
        }

        if (! empty($filters['project_type'])) {
            $query->where('project_type', $filters['project_type']);
        }

        if (! empty($filters['location'])) {
            $query->where('project_location', $filters['location']);
        }

        if (! empty($filters['risk_level'])) {
            $query->where('overall_level', $filters['risk_level']);
        }

        return $query;
    }

    /** Resolve the selected range preset (or custom dates) into a period. */
    protected function period(array $filters): array
    {
        $today = Carbon::today();

        return match ($filters['range'] ?? '') {
            'today'  => [$today->copy()->startOfDay(), $today->copy()->endOfDay()],
            '7d'     => [$today->copy()->subDays(6)->startOfDay(), $today->copy()->endOfDay()],
            '30d'    => [$today->copy()->subDays(29)->startOfDay(), $today->copy()->endOfDay()],
            '3m'     => [$today->copy()->subMonthsNoOverflow(3)->startOfDay(), $today->copy()->endOfDay()],
            '6m'     => [$today->copy()->subMonthsNoOverflow(6)->startOfDay(), $today->copy()->endOfDay()],
            'year'   => [$today->copy()->startOfYear(), $today->copy()->endOfYear()],
            'custom' => [
                Carbon::parse($filters['start_date'])->startOfDay(),
                Carbon::parse($filters['end_date'])->endOfDay(),
            ],
            default  => [null, null],
        };
    }

    protected function periodLabel(array $filters, ?Carbon $from, ?Carbon $to): string
    {
        if (($filters['range'] ?? '') === 'today') {
            return 'Today';
        }

        if (! $from || ! $to) {
            return 'All time';
        }

        return $from->format('M j, Y') . ' – ' . $to->format('M j, Y');
    }

    // Aggregations

    protected function stats(Builder $base, array $elevated): object
    {
        $in = fn(string $column) => "$column IN (" . implode(',', array_fill(0, count($elevated), '?')) . ')';
        $bindings = [...$elevated, ...$elevated, ...$elevated];

        return (clone $base)
            ->selectRaw("
                COUNT(*) as assessments,
                COUNT(DISTINCT project_id) as projects,
                AVG(disruption_risk) as avg_disruption,
                AVG(cost_overrun_risk) as avg_cost,
                AVG(overall_risk) as avg_overall,
                MAX(COALESCE(assessment_date, created_at)) as last_at,
                SUM({$in('overall_level')}) as elevated_count,
                COUNT(DISTINCT CASE WHEN {$in('disruption_level')} THEN project_id END) as disruption_projects,
                COUNT(DISTINCT CASE WHEN {$in('cost_overrun_level')} THEN project_id END) as cost_projects
            ", $bindings)
            ->first();
    }

    /**
     * Assessment counts per RiskLevel for a stored level column. Series and
     * colors both follow the configured RiskLevel order (max_score asc) so a
     * slice never picks up another level's color. Levels that exist in old
     * rows but no longer in the config are grouped as "Other" (neutral).
     */
    protected function distribution(Builder $base, string $column, array $levelOrder, array $levelColors): array
    {
        $rows = (clone $base)
            ->selectRaw("$column as label, COUNT(*) as total")
            ->groupBy($column)
            ->pluck('total', 'label');

        $labels = [];
        $series = [];
        $colors = [];

        foreach ($levelOrder as $level) {
            if ((int) ($rows[$level] ?? 0) > 0) {
                $labels[] = $level;
                $series[] = (int) $rows[$level];
                $colors[] = $this->hex($levelColors[$level] ?? null);
            }
        }

        $other = $rows->except($levelOrder)->sum();
        if ($other > 0) {
            $labels[] = 'Other';
            $series[] = (int) $other;
            $colors[] = self::NEUTRAL_HEX;
        }

        return compact('labels', 'series', 'colors');
    }

    /**
     * Monthly buckets over the selected period. Months without assessments
     * keep a zero count and a null average (rendered as a gap) so no trend
     * is ever fabricated.
     */
    protected function monthlyTrends(Builder $base, Carbon $from, Carbon $to): array
    {
        $rows = (clone $base)
            ->selectRaw($this->monthExpression() . " as ym,
                COUNT(*) as total,
                AVG(disruption_risk) as disruption,
                AVG(cost_overrun_risk) as cost,
                AVG(overall_risk) as overall")
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $months = [];
        $cursor = $from->copy()->startOfMonth();
        $end    = $to->copy()->startOfMonth();

        while ($cursor <= $end) {
            $months[] = $cursor->format('Y-m');
            $cursor->addMonthNoOverflow();
        }

        return [
            'months' => $months,
            'rows'   => $rows,
        ];
    }

    /**
     * Factor averages per factor key, split by the model (disruption / cost)
     * each factor belongs to in config('risk.factors'). The 1-5 ordinal
     * ratings are normalized to 0-100 with the same formula the assessment
     * service uses, so no second scoring formula is introduced.
     */
    protected function factorBreakdown(Builder $base, string $model): array
    {
        $defs = collect(config('risk.factors', []))->filter(fn($factor) => $factor['model'] === $model);

        if ($defs->isEmpty()) {
            return [];
        }

        $ratings = (clone $base)->whereNotNull('factor_ratings')->pluck('factor_ratings');

        $sums   = [];
        $counts = [];

        foreach ($ratings as $map) {
            if (! is_array($map)) {
                continue;
            }

            foreach ($defs->keys() as $key) {
                $value = $map[$key] ?? null;

                if (is_numeric($value) && $value >= 1 && $value <= 5) {
                    $sums[$key]   = ($sums[$key] ?? 0) + $value;
                    $counts[$key] = ($counts[$key] ?? 0) + 1;
                }
            }
        }

        return collect($sums)
            ->map(fn($sum, $key) => [
                'name'  => $defs[$key]['label'],
                // (rating - 1) / 4 x 100 — the existing ordinal normalization.
                'value' => round((($sum / $counts[$key]) - 1) / 4 * 100, 1),
                'rated' => $counts[$key],
            ])
            ->sortByDesc('value')
            ->take(8)
            ->values()
            ->all();
    }

    /**
     * Highest overall risk per project — only each project's latest
     * assessment inside the filtered set is counted, so re-assessments of
     * the same project never duplicate a bar.
     */
    protected function topProjects(Builder $base, array $levelColors): array
    {
        $latestIds = (clone $base)
            ->whereNotNull('project_id')
            ->selectRaw('MAX(id) as id')
            ->groupBy('project_id')
            ->pluck('id');

        if ($latestIds->isEmpty()) {
            return [];
        }

        return RiskAssessment::query()
            ->whereIn('id', $latestIds)
            ->orderByDesc('overall_risk')
            ->limit(8)
            ->get(['project_name', 'overall_risk', 'overall_level'])
            ->map(fn($row) => [
                'name'  => $row->project_name,
                'value' => (float) $row->overall_risk,
                'color' => $this->hex($levelColors[$row->overall_level] ?? null),
            ])
            ->all();
    }

    protected function typeBreakdown(Builder $base): array
    {
        $names = collect(config('risk.options.project_type'));

        return (clone $base)
            ->selectRaw('project_type as label, COUNT(*) as total')
            ->groupBy('project_type')
            ->orderByDesc('total')
            ->get()
            ->map(fn($row) => [
                'name'  => $names[$row->label] ?? str_replace('_', ' ', (string) $row->label),
                'value' => (int) $row->total,
            ])
            ->all();
    }

    protected function locationBreakdown(Builder $base): array
    {
        return (clone $base)
            ->selectRaw('project_location as label, COUNT(*) as total')
            ->groupBy('project_location')
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn($row) => [
                'name'  => $row->label ?: 'Not specified',
                'value' => (int) $row->total,
            ])
            ->all();
    }

    protected function userBreakdown(Builder $base): array
    {
        $rows = (clone $base)
            ->whereNotNull('user_id')
            ->selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $names = User::query()->whereIn('id', $rows->pluck('user_id'))->pluck('name', 'id');

        return $rows
            ->map(fn($row) => [
                'name'  => $names[$row->user_id] ?? "User #{$row->user_id}",
                'value' => (int) $row->total,
            ])
            ->all();
    }

    protected function recentAssessments(Builder $base, bool $isAdmin): Collection
    {
        return (clone $base)
            ->with($isAdmin ? ['user:id,name,user_type'] : [])
            ->select([
                'id',
                'user_id',
                'project_id',
                'project_name',
                'project_type',
                'project_location',
                'disruption_risk',
                'disruption_level',
                'cost_overrun_risk',
                'cost_overrun_level',
                'overall_risk',
                'overall_level',
                'assessment_date',
                'created_at'
            ])
            ->latest('assessment_date')
            ->latest('id')
            ->limit(8)
            ->get();
    }

    // Chart payload assembly

    protected function distributionCharts(Builder $base, array $levelOrder, array $levelColors): array
    {
        $charts = [];
        $overall = $this->distribution($base, 'overall_level', $levelOrder, $levelColors);

        foreach (
            [
                'overall-distribution'    => ['column' => 'overall_level',      'title' => 'Overall Risk Classification'],
                'disruption-distribution' => ['column' => 'disruption_level',   'title' => 'Disruption Risk Classification'],
                'cost-distribution'       => ['column' => 'cost_overrun_level', 'title' => 'Cost Overrun Risk Classification'],
            ] as $id => $meta
        ) {
            $data = $id === 'overall-distribution' ? $overall : $this->distribution($base, $meta['column'], $levelOrder, $levelColors);

            $charts[$id] = [
                'type'    => 'donut',
                'labels'  => $data['labels'],
                'series'  => $data['series'],
                'colors'  => $data['colors'],
                'unit'    => 'Assessments',
            ];
        }

        return $charts;
    }

    protected function trendCharts(array $trends): array
    {
        $months = collect($trends['months'])
            ->map(fn($ym) => Carbon::parse($ym . '-01')->format('M y'))
            ->all();

        $counts   = $this->series($trends, 'total', 0);
        $disrupt  = $this->series($trends, 'disruption', null);
        $cost     = $this->series($trends, 'cost', null);
        $overall  = $this->series($trends, 'overall', null);

        $charts = [
            'activity' => [
                'type'    => 'area',
                'labels'  => $months,
                'series'  => [['name' => 'Assessments', 'data' => $counts]],
                'colors'  => [self::PRIMARY_HEX],
                'unit'    => 'assessments',
                'yIntegers' => true,
            ],
            'trend-scores' => [
                'type'    => 'line',
                'labels'  => $months,
                'series'  => [
                    ['name' => 'Disruption risk', 'data' => $disrupt],
                    ['name' => 'Cost overrun risk', 'data' => $cost],
                    ['name' => 'Overall risk', 'data' => $overall],
                ],
                'colors'  => ['#E8742C', '#2A5F9E', '#755b00'],
                'unit'    => '%',
                'yMax'    => 100,
            ],
        ];

        return $charts;
    }

    protected function factorCharts(Builder $base): array
    {
        $charts = [];

        foreach (
            [
                'disruption-factors' => ['model' => 'disruption', 'name' => 'Disruption factors'],
                'cost-factors'       => ['model' => 'cost', 'name' => 'Cost overrun factors'],
            ] as $id => $meta
        ) {
            $data = $this->factorBreakdown($base, $meta['model']);

            if ($data) {
                $charts[$id] = [
                    'type'       => 'bar',
                    'horizontal' => true,
                    'labels'     => array_column($data, 'name'),
                    'series'     => [['name' => $meta['name'], 'data' => array_column($data, 'value')]],
                    'colors'     => [self::PRIMARY_HEX],
                    'unit'       => '%',
                    'yMax'       => 100,
                    'rated'      => array_column($data, 'rated'),
                ];
            }
        }

        return $charts;
    }

    protected function insightCharts(Builder $base, bool $isAdmin): array
    {
        $charts = [];
        $levelColors = RiskLevel::colorMap();

        $topProjects = $this->topProjects($base, $levelColors);

        if ($topProjects) {
            $charts['top-projects'] = [
                'type'       => 'bar',
                'horizontal' => true,
                'labels'     => array_column($topProjects, 'name'),
                'series'     => [['name' => 'Overall risk', 'data' => array_column($topProjects, 'value')]],
                'colors'     => array_column($topProjects, 'color'),
                'distributed' => true,
                'unit'       => '%',
                'yMax'       => 100,
            ];
        }

        $types = $this->typeBreakdown($base);

        if ($types) {
            $charts['by-type'] = [
                'type'    => 'bar',
                'labels'  => array_column($types, 'name'),
                'series'  => [['name' => 'Assessments', 'data' => array_column($types, 'value')]],
                'colors'  => [self::PRIMARY_HEX],
                'unit'    => 'assessments',
                'yIntegers' => true,
            ];
        }

        $locations = $this->locationBreakdown($base);

        if ($locations) {
            $charts['by-location'] = [
                'type'       => 'bar',
                'horizontal' => true,
                'labels'     => array_column($locations, 'name'),
                'series'     => [['name' => 'Assessments', 'data' => array_column($locations, 'value')]],
                'colors'     => [self::PRIMARY_HEX],
                'unit'       => 'assessments',
                'yIntegers'  => true,
            ];
        }

        if ($isAdmin) {
            $users = $this->userBreakdown($base);

            if ($users) {
                $charts['by-users'] = [
                    'type'       => 'bar',
                    'horizontal' => true,
                    'labels'     => array_column($users, 'name'),
                    'series'     => [['name' => 'Assessments', 'data' => array_column($users, 'value')]],
                    'colors'     => [self::PRIMARY_HEX],
                    'unit'       => 'assessments',
                    'yIntegers'  => true,
                ];
            }
        }

        return $charts;
    }

    // Helpers

    /**
     * Year-month bucket expression that works on both MySQL/MariaDB and SQLite.
     * SQLite is used by the automated test suite; production runs on MySQL.
     */
    protected function monthExpression(): string
    {
        $column = 'COALESCE(assessment_date, created_at)';

        return DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', {$column})"
            : "DATE_FORMAT({$column}, '%Y-%m')";
    }

    /** Assessment count across all time (period filters not applied). */
    protected function allTimeCount(bool $isAdmin): int
    {
        return $isAdmin
            ? RiskAssessment::count()
            : RiskAssessment::where('user_id', Auth::id())->count();
    }

    /** One series out of the monthly aggregate rows; missing months get $fill (null for averages, 0 for counts). */
    protected function series(array $trends, string $column, mixed $fill): array
    {
        return collect($trends['months'])
            ->map(fn($ym) => isset($trends['rows'][$ym])
                ? round((float) $trends['rows'][$ym]->{$column}, 1)
                : $fill)
            ->all();
    }

    protected function hex(?string $color): string
    {
        return self::COLOR_HEX[strtolower((string) $color)] ?? self::NEUTRAL_HEX;
    }

    protected function roundOrNull(mixed $value): ?float
    {
        return $value === null ? null : round((float) $value, 1);
    }
}
