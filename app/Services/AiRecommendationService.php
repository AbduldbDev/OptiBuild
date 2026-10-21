<?php

namespace App\Services;

use App\Models\RiskAssessment;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

/**
 * Supplementary AI feedback from Gemini or DeepSeek, chosen with RISK_AI_PROVIDER.
 *
 * - Reads the already-computed results; it never changes scores or the
 *   rule-based recommendations.
 * - generateFor() never throws: on any failure the assessment keeps its
 *   system-generated recommendations and ai_status is set accordingly.
 */
class AiRecommendationService
{
    /** Settings of the provider selected by RISK_AI_PROVIDER. */
    protected function provider(): array
    {
        $name = strtolower((string) config('risk.ai.provider'));

        return config("risk.ai.providers.$name") ?? [];
    }

    public function generateFor(RiskAssessment $assessment): void
    {
        $provider = $this->provider();
        $key      = $provider['key'] ?? null;

        if (! config('risk.ai.enabled') || blank($key)) {
            $assessment->update(['ai_status' => 'unavailable']);

            return;
        }

        // PHP's max_execution_time (often 30-60s) would kill the script with an uncatchable
        // fatal error if the API is slow. Give this step its own allowance beyond the HTTP timeout.
        @set_time_limit((int) config('risk.ai.timeout') + 30);

        try {
            $feedback = $this->requestFeedback($assessment, $provider);

            $assessment->update([
                'ai_feedback'     => $feedback,
                'ai_status'       => 'completed',
                'ai_model'        => $provider['label'] . ' · ' . $provider['model'],
                'ai_generated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
            $assessment->update(['ai_status' => 'failed']);
        }
    }

    protected function requestFeedback(RiskAssessment $a, array $provider): array
    {
        $userContent = json_encode($this->context($a), JSON_UNESCAPED_UNICODE);

        $text = match (strtolower((string) config('risk.ai.provider'))) {
            'deepseek' => $this->callDeepSeek($provider, $userContent),
            default    => $this->callGemini($provider, $userContent),
        };

        if (blank($text)) {
            throw new \RuntimeException($provider['label'] . ' returned no content.');
        }

        return $this->parse($text);
    }

    // No automatic retries: a retry would double the worst-case wait on the form submit.
    protected function http(string $label)
    {
        return Http::connectTimeout(10)->timeout((int) config('risk.ai.timeout'))->acceptJson();
    }

    protected function callGemini(array $p, string $userContent): ?string
    {
        $config = [
            'temperature'      => 0.4,
            'maxOutputTokens'  => 4096, // generous: some models spend part of this on reasoning
            'responseMimeType' => 'application/json',
        ];

        if (filled($p['thinking'] ?? null)) {
            $config['thinkingConfig'] = ['thinkingLevel' => $p['thinking']];
        }

        $response = $this->http('gemini')
            ->withHeaders(['x-goog-api-key' => $p['key']])
            ->post(rtrim($p['endpoint'], '/') . '/' . $p['model'] . ':generateContent', [
                'systemInstruction' => ['parts' => [['text' => $this->systemPrompt()]]],
                'contents'          => [['role' => 'user', 'parts' => [['text' => $userContent]]]],
                'generationConfig'  => $config,
            ])
            ->throw();

        return $response->json('candidates.0.content.parts.0.text');
    }

    protected function callDeepSeek(array $p, string $userContent): ?string
    {
        $payload = [
            'model'    => $p['model'],
            'messages' => [
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user', 'content' => $userContent],
            ],
            // JSON mode: the prompt must mention "json" (it does) and max_tokens must be
            // large enough that the output is not cut off mid-object.
            'response_format' => ['type' => 'json_object'],
            'max_tokens'      => 4096,
            'stream'          => false,
        ];

        if (filled($p['thinking'] ?? null)) {
            $payload['thinking'] = ['type' => $p['thinking']];
        }

        $text = null;

        // DeepSeek documents that JSON mode may occasionally return empty content: retry once.
        foreach ([1, 2] as $attempt) {
            $text = $this->http('deepseek')->withToken($p['key'])
                ->post($p['endpoint'], $payload)
                ->throw()
                ->json('choices.0.message.content');

            if (filled($text)) {
                break;
            }
        }

        return $text;
    }

    protected function systemPrompt(): string
    {
        return <<<'PROMPT'
            You are a construction risk advisor for housing and infrastructure projects in Laguna Province, Philippines (CALABARZON).

            You are given the output of a Predictive Risk Assessment System: risk scores (0-100%), risk levels, per-category breakdowns, project inputs, detailed factor ratings (1 = lowest risk, 5 = highest risk, shown as text), and the system's own rule-based recommendations.

            Rules:
            - The scores, levels and system recommendations are final. Do NOT recompute, change, or contradict them.
            - Explain in plain language what is driving the risk, referring to the highest-scoring categories and the worst-rated factors.
            - Add practical, project-specific suggestions that go BEYOND the system recommendations (do not just repeat them).
            - Factors that are missing were not provided; do not assume anything about them.
            - Keep each item to one or two sentences. Do not invent facts that are not in the data.

            Reply ONLY with a JSON object in exactly this shape:
            {"summary": "2-3 sentence overview", "key_drivers": ["..."], "additional_actions": ["..."], "watch_items": ["..."]}
            PROMPT;
    }

    /** Only what the model needs. Names of people, firms and exact location are left out on purpose. */
    protected function context(RiskAssessment $a): array
    {
        $trim = fn(array $categories) => collect($categories)
            ->reject(fn($c) => ! empty($c['no_data']))
            ->map(fn($c) => [
                'category' => $c['label'],
                'risk_percent' => $c['score'],
                'level' => $c['level'],
            ])->values()->all();

        // Optional variances are null when the user did not provide them (not "0%").
        $pct = fn($v) => $v === null ? null : (float) $v;

        return [
            'project_type' => config("risk.options.project_type.{$a->project_type}", $a->project_type),
            'scores' => [
                'overall'      => ['percent' => (float) $a->overall_risk, 'level' => $a->overall_level],
                'disruption'   => ['percent' => (float) $a->disruption_risk, 'level' => $a->disruption_level],
                'cost_overrun' => ['percent' => (float) $a->cost_overrun_risk, 'level' => $a->cost_overrun_level],
            ],
            'disruption_categories' => $trim($a->disruption_breakdown),
            'cost_categories'       => $trim($a->cost_breakdown),
            'project_inputs' => [
                'planned_completion_percent'  => (float) $a->planned_completion,
                'actual_completion_percent'   => (float) $a->actual_completion,
                'budget_utilized_percent'     => (float) $a->budget_utilized,
                'delays_encountered'          => $a->delays_count,
                'weather_delay_days'          => $a->weather_delay_days,
                'material_cost_variance_percent'  => $pct($a->material_cost_variance),
                'labor_cost_variance_percent'     => $pct($a->labor_cost_variance),
                'equipment_cost_variance_percent' => $pct($a->equipment_cost_variance),
                'workforce_required'          => $a->required_workforce,
                'workforce_available'         => $a->available_workforce,
                'equipment_availability_percent' => (float) $a->equipment_availability,
                'design_changes'              => config("risk.options.design_changes.{$a->design_changes}"),
                'scope_changes'               => config("risk.options.scope_adjustments.{$a->scope_adjustments}"),
                'permit_issues'               => config("risk.options.permit_issues.{$a->permit_issues}"),
                'material_delivery'           => config("risk.options.material_delivery_status.{$a->material_delivery_status}"),
                'subcontractor_performance'   => config("risk.options.subcontractor_performance.{$a->subcontractor_performance}"),
                'cash_flow'                   => config("risk.options.cash_flow_status.{$a->cash_flow_status}"),
            ],
            // Table 1 / Table 2 factor ratings, as readable text (only the answered ones).
            'factor_ratings' => $this->factorRatings($a),
            'system_recommendations' => collect($a->recommendations)->map(fn($r) => [
                'category' => $r['category'],
                'severity' => $r['severity'],
                'action'   => $r['action'],
            ])->all(),
        ];
    }

    protected function factorRatings(RiskAssessment $a): array
    {
        $ratings = $a->factor_ratings ?? [];
        $out     = [];

        foreach (config('risk.factors', []) as $key => $factor) {
            if (! isset($ratings[$key])) {
                continue;
            }

            $out[$factor['label']] = config("risk.scales.{$factor['scale']}.{$ratings[$key]}", (string) $ratings[$key]);
        }

        return $out;
    }

    protected function parse(string $text): array
    {
        $text = trim(preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($text)));

        $data = json_decode($text, true, 512, JSON_THROW_ON_ERROR);

        $list = fn($value) => array_values(array_filter(
            array_map(fn($v) => trim((string) $v), array_slice(Arr::wrap($value), 0, 6))
        ));

        $feedback = [
            'summary'            => trim((string) ($data['summary'] ?? '')),
            'key_drivers'        => $list($data['key_drivers'] ?? []),
            'additional_actions' => $list($data['additional_actions'] ?? []),
            'watch_items'        => $list($data['watch_items'] ?? []),
        ];

        if ($feedback['summary'] === '' && ! $feedback['key_drivers'] && ! $feedback['additional_actions']) {
            throw new \RuntimeException('AI response had no usable content.');
        }

        return $feedback;
    }
}
