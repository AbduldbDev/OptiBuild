<?php

namespace App\Services;

use App\Models\RiskAssessment;
use App\Models\RiskCap;
use App\Models\RiskLevel;
use App\Models\RiskRecommendation;
use App\Models\RiskSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 *   Within-factor normalization : sub risk      = actual / maximum x 100
 *   Weighted aggregation        : category risk = sum(sub risk x weight)
 *   Final score                 : model risk    = sum(category risk x weight), normalized to 0-100
 *
 * Two models (disruption = SOP 1, cost overrun = SOP 2) are combined into an overall index.
 * R², overall weights and recommendation thresholds come from the risk_settings table
 * (seeded from config/risk.php). Everything else still comes from config/risk.php.
 *
 * Indicators that were left blank (null) are skipped and the remaining weights are
 * renormalized, so a missing optional input never lowers the score by counting as "0% risk".
 */
class RiskAssessmentService
{
    /**
     * Active settings = the latest RiskSetting version.
     * Not memoized on the instance, so a newly saved version is picked up immediately
     * (RiskSetting::resolved() is cached and the cache is cleared on every save).
     */
    protected function settings(): array
    {
        return RiskSetting::resolved();
    }

    /** Validate-and-store entry point used by the controller. */
    public function assessAndStore(array $data, ?int $userId = null): RiskAssessment
    {
        $result = $this->assess($data);

        return DB::transaction(function () use ($data, $result, $userId) {
            return RiskAssessment::create([
                'user_id' => $userId,

                'project_id'           => $data['project_id'],
                'project_name'           => $data['project_name'],
                'project_type'           => $data['project_type'],
                'start_date'             => $data['start_date'],
                'target_completion_date' => $data['target_completion_date'],
                'assessment_date'        => $data['assessment_date'] ?? now()->toDateString(),
                'total_budget'           => $data['total_budget'],
                'project_location'       => $data['project_location'],
                'contractor'             => $data['contractor'],
                'project_manager'        => $data['project_manager'],

                'planned_completion'      => $data['planned_completion'],
                'actual_completion'       => $data['actual_completion'],
                'budget_utilized'         => $data['budget_utilized'],
                'delays_count'            => $data['delays_count'],
                'design_changes'          => $data['design_changes'],
                'scope_adjustments'       => $data['scope_adjustments'],
                'permit_issues'           => $data['permit_issues'],
                'material_cost_variance'  => $data['material_cost_variance'],
                // Blank stays NULL ("not provided"), it is no longer stored as 0.
                'labor_cost_variance'     => $this->nullIfBlank($data['labor_cost_variance'] ?? null),
                'equipment_cost_variance' => $this->nullIfBlank($data['equipment_cost_variance'] ?? null),
                'weather_delay_days'      => $data['weather_delay_days'],

                'required_workforce'        => $data['required_workforce'],
                'available_workforce'       => $data['available_workforce'],
                'equipment_availability'    => $data['equipment_availability'],
                'material_delivery_status'  => $data['material_delivery_status'],
                'subcontractor_performance' => $data['subcontractor_performance'],
                'cash_flow_status'          => $data['cash_flow_status'],

                // indicators rated 1-5 (only the answered ones are kept)
                'factor_ratings' => $this->cleanFactors($data['factors'] ?? []),

                'disruption_risk'    => $result['disruption']['score'],
                'disruption_level'   => $result['disruption']['level'],
                'cost_overrun_risk'  => $result['cost']['score'],
                'cost_overrun_level' => $result['cost']['level'],
                'overall_risk'       => $result['overall']['score'],
                'overall_level'      => $result['overall']['level'],
                'disruption_r2'      => $result['disruption']['r_squared'],
                'cost_r2'            => $result['cost']['r_squared'],

                'disruption_breakdown' => $result['disruption']['categories'],
                'cost_breakdown'       => $result['cost']['categories'],
                'recommendations'      => $result['recommendations'],
                'summary'              => $result['summary'],

                'remarks'            => $data['remarks'] ?? null,
                'privacy_consent_at' => $data['privacy_consent_at'] ?? null,
            ]);
        });
    }

    /** Record the actual outcomes of a finished project (used later to validate accuracy / MAD). */
    public function closeOut(int $id, array $data): RiskAssessment
    {
        $assessment = RiskAssessment::findOrFail($id);

        $assessment->update([
            'actual_delay_days'           => $data['actual_delay_days'],
            'actual_cost_overrun_percent' => $data['actual_cost_overrun_percent'],
            'closed_at'                   => now(),
        ]);

        return $assessment;
    }

    // Pure computation: input array in, full result array out.
    public function assess(array $data): array
    {
        $indicators = $this->computeIndicators($data);

        $disruption = $this->scoreModel('disruption', $indicators);
        $cost       = $this->scoreModel('cost', $indicators);

        $w = $this->settings()['overall_weights'];
        $overallScore = $this->weightedMean([
            [$disruption['score'], $w['disruption']],
            [$cost['score'], $w['cost']],
        ]);
        $overall = [
            'score' => round($overallScore, 2),
            'level' => $this->level($overallScore)['label'],
        ];

        return [
            'indicators'      => $indicators,
            'disruption'      => $disruption,
            'cost'            => $cost,
            'overall'         => $overall,
            'recommendations' => $this->buildRecommendations($disruption, $cost),
            'summary'         => $this->summaryFor($overall['level']),
        ];
    }

    // Within-factor normalization (every indicator -> 0..100, or null when not provided)
    protected function computeIndicators(array $d): array
    {
        $caps = RiskCap::resolved();

        // Timeline is measured up to the assessment date, so past / completed projects are scored correctly.
        $elapsed = $this->elapsedTimePercent(
            $d['start_date'],
            $d['target_completion_date'],
            $d['assessment_date'] ?? null,
        );

        $required  = max(1, (float) $d['required_workforce']);
        $available = (float) $d['available_workforce'];

        $core = [
            'schedule_slippage'  => $this->cap(max(0, $d['planned_completion'] - $d['actual_completion']), $caps['schedule_slippage_points']),
            'timeline_lag'       => $this->cap(max(0, $elapsed - $d['actual_completion']), $caps['timeline_lag_points']),
            'delays_encountered' => $this->cap($d['delays_count'], $caps['delays_count']),
            'subcontractor'      => $this->ordinal($d['subcontractor_performance']),

            'workforce_shortage' => $this->clamp(max(0, $required - $available) / $required * 100),

            'delivery_status'       => $this->ordinal($d['material_delivery_status']),
            'equipment_unavailable' => $this->clamp(100 - (float) $d['equipment_availability']),

            'cash_flow'  => $this->ordinal($d['cash_flow_status']),
            'budget_gap' => $this->cap(max(0, $d['budget_utilized'] - $d['actual_completion']), $caps['budget_gap_points']),

            'weather_delays' => $this->cap($d['weather_delay_days'], $caps['weather_delay_days']),
            'permit_issues'  => $this->ordinal($d['permit_issues']),

            'material_variance'  => $this->cap(max(0, $d['material_cost_variance']), $caps['cost_variance_percent']),
            // Optional: null = not provided -> skipped (not counted as 0% risk)
            'labor_variance'     => $this->capNullable($d['labor_cost_variance'] ?? null, $caps['cost_variance_percent']),
            'equipment_variance' => $this->capNullable($d['equipment_cost_variance'] ?? null, $caps['cost_variance_percent']),

            'design_changes'    => $this->ordinal($d['design_changes']),
            'scope_adjustments' => $this->ordinal($d['scope_adjustments']),
        ];

        // Table 1 / Table 2 indicators rated 1-5 on the form (config('risk.factors')).
        $factors = [];
        foreach (array_keys(config('risk.factors', [])) as $key) {
            $value = $d['factors'][$key] ?? null;
            $factors[$key] = ($value === null || $value === '') ? null : $this->ordinal($value);
        }

        return $core + $factors;
    }

    // Weighted aggregation and final normalization
    protected function scoreModel(string $model, array $indicators): array
    {
        $definition = config("risk.models.$model");
        // Category + indicator weights from the latest settings version (config values are the fallback).
        $mw = $this->settings()['model_weights'][$model] ?? [];
        $categories = [];
        $pairs      = [];

        foreach ($definition['categories'] as $key => $cat) {
            $subPairs = [];
            $subs     = [];

            $catWeight = $mw[$key]['weight'] ?? $cat['weight'];

            foreach ($cat['indicators'] as $indicator => $defaultWeight) {
                $weight = $mw[$key]['indicators'][$indicator] ?? $defaultWeight;
                $score  = $indicators[$indicator] ?? null;

                if ($score === null) {
                    // Not provided: listed for transparency, but excluded from the weighted mean.
                    $subs[] = ['indicator' => $indicator, 'score' => null, 'weight' => $weight];
                    continue;
                }

                $subPairs[] = [$score, $weight];
                $subs[]     = [
                    'indicator' => $indicator,
                    'score'     => round($score, 2),
                    'weight'    => $weight,
                ];
            }

            // A category with no answered indicator is excluded from the model score.
            if (! $subPairs) {
                $categories[$key] = [
                    'label'      => $cat['label'],
                    'weight'     => $catWeight,
                    'score'      => 0.0,
                    'level'      => $this->levels()[0]['label'],
                    'indicators' => $subs,
                    'no_data'    => true,
                ];
                continue;
            }

            $categoryScore = $this->weightedMean($subPairs);
            $pairs[]       = [$categoryScore, $catWeight];

            $categories[$key] = [
                'label'      => $cat['label'],
                'weight'     => $catWeight,
                'score'      => round($categoryScore, 2),
                'level'      => $this->level($categoryScore)['label'],
                'indicators' => $subs,
            ];
        }

        $score = $this->weightedMean($pairs);
        $r2    = $this->settings()['r_squared'][$model];

        return [
            'label'       => $definition['label'],
            'score'       => round($score, 2),
            'level'       => $this->level($score)['label'],
            'r_squared'   => $r2,
            'reliability' => $this->reliability($r2),
            'categories'  => $categories,
        ];
    }

    /** "category.severity" => [texts] from the risk_recommendations table; false = table unavailable. */
    protected array|false|null $recommendationMap = null;

    /**
     * Active recommendations for a category + severity, managed in the database.
     * Only if the table can't be read at all do we fall back to the defaults in config/risk.php.
     */

    protected function recommendationActions(string $category, string $severity): array
    {
        if ($this->recommendationMap === null) {
            $this->recommendationMap = RiskRecommendation::activeMap() ?? false;
        }

        if ($this->recommendationMap === false) {
            return [];
        }

        return $this->recommendationMap["$category.$severity"] ?? [];
    }


    // Recommendations
    protected function buildRecommendations(array $disruption, array $cost): array
    {
        $s         = $this->settings();
        $threshold = $s['recommendation_threshold'];
        $high      = $s['high_threshold'];
        $items     = [];

        foreach (['disruption' => $disruption, 'cost' => $cost] as $type => $model) {
            foreach ($model['categories'] as $key => $cat) {
                if (! empty($cat['no_data']) || $cat['score'] < $threshold) {
                    continue;
                }
                $severity = $cat['score'] >= $high ? 'high' : 'moderate';
                $actions  = $this->recommendationActions($key, $severity);

                $items[] = [
                    'type'     => $type === 'disruption' ? 'Project Disruption' : 'Cost Overrun',
                    'category' => $cat['label'],
                    'score'    => $cat['score'],
                    'level'    => $cat['level'],
                    'severity' => $severity,
                    // All active recommendations for this category + severity, as saved in the DB.
                    'actions'  => $actions,
                    // Single joined text kept so older views / the AI prompt keep working.
                    'action'   => implode(' ', $actions),
                ];
            }
        }

        usort($items, fn($a, $b) => $b['score'] <=> $a['score']);

        return $items;
    }

    /** Risk levels (lowest band first) from the risk_levels table; config/risk.php if unavailable. */
    protected ?array $levels = null;

    protected function levels(): array
    {
        return $this->levels ??= RiskLevel::resolved();
    }

    /** Overall summary message for a level label (DB first, config default as fallback). */
    protected function summaryFor(string $label): ?string
    {
        foreach ($this->levels() as $level) {
            if ($level['label'] === $label) {
                return $level['summary'] ?: config("risk.summaries.$label");
            }
        }

        return config("risk.summaries.$label");
    }

    // Helpers
    protected function weightedMean(array $pairs): float
    {
        $sumW = array_sum(array_column($pairs, 1));
        if ($sumW <= 0) {
            return 0.0;
        }

        $sum = 0.0;
        foreach ($pairs as [$score, $weight]) {
            $sum += $score * $weight;
        }

        return $this->clamp($sum / $sumW);
    }

    protected function level(float $score): array
    {
        $levels = $this->levels();

        foreach ($levels as $level) {
            if ($score <= $level['max']) {
                return $level;
            }
        }

        return end($levels);
    }

    protected function reliability(float $r2): string
    {
        $t = $this->settings()['r_squared_thresholds'];

        return match (true) {
            $r2 >= $t['strong']   => 'Strong fit',
            $r2 >= $t['moderate'] => 'Moderate fit',
            default               => 'Weak fit',
        };
    }

    /** Time elapsed (up to $asOf, default today) as a % of the planned duration (0-100). */
    protected function elapsedTimePercent($start, $end, $asOf = null): float
    {
        $start = Carbon::parse($start)->startOfDay();
        $end   = Carbon::parse($end)->startOfDay();
        $asOf  = $asOf ? Carbon::parse($asOf)->startOfDay() : now()->startOfDay();
        $total = max(1, $start->diffInDays($end));

        return $this->clamp(($start->diffInDays($asOf, false) / $total) * 100);
    }

    /** value / cap x 100, limited to 0..100. */
    protected function cap(float|int $value, float|int $cap): float
    {
        return $cap > 0 ? $this->clamp($value / $cap * 100) : 0.0;
    }

    /** Same as cap(), but a blank value stays null ("not provided"). */
    protected function capNullable(mixed $value, float|int $cap): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $this->cap(max(0, (float) $value), $cap);
    }

    /** Ordinal 1..5 -> 0..100. */
    protected function ordinal(int|string $value): float
    {
        return $this->clamp((((int) $value) - 1) / 4 * 100);
    }

    protected function clamp(float $value): float
    {
        return max(0.0, min(100.0, $value));
    }

    protected function nullIfBlank(mixed $value): mixed
    {
        return ($value === null || $value === '') ? null : $value;
    }

    protected function cleanFactors(array $factors): array
    {
        $clean = [];
        foreach (array_keys(config('risk.factors', [])) as $key) {
            $value = $factors[$key] ?? null;
            if ($value !== null && $value !== '' && (int) $value >= 1 && (int) $value <= 5) {
                $clean[$key] = (int) $value;
            }
        }

        return $clean;
    }

    public function delete(int $id)
    {
        $assessment = RiskAssessment::findOrFail($id);
        $assessment->delete();

        return $assessment;
    }
}
