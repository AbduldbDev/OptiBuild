<?php

namespace App\Services;

use App\Models\RiskSetting;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;

class RiskSettingService
{
    public function getEditData(): array
    {
        $current = RiskSetting::latestVersion() ?? new RiskSetting(RiskSetting::defaults());
        $history = RiskSetting::with('user')->latest('id')->paginate(10);

        return compact('current', 'history');
    }

    public function update(array $data)
    {
        if ($data['overall_weight_disruption'] + $data['overall_weight_cost'] <= 0) {
            throw ValidationException::withMessages([
                'overall_weight_disruption' => 'At least one overall weight must be greater than 0.',
            ]);
        }


        $latest = RiskSetting::latestVersion();
        if ($latest) {
            $same = collect(RiskSetting::VALUE_FIELDS)->every(
                fn($f) => (float) $latest->{$f} === (float) $data[$f]
            );

            if ($same) {
                return redirect()->route('risk-settings.edit')
                    ->with('info', 'No changes detected. No new version was created.');
            }
        }

        $data = RiskSetting::create($data + [
            'user_id'       => Auth::id(),
            'model_weights' => RiskSetting::buildWeights($latest?->model_weights),
        ]);

        return $data;
    }

    public function getWeightsEditData(): array
    {
        $resolved = RiskSetting::resolved();

        return [
            'models' => config('risk.models'),
            'weights' => $resolved['model_weights'],
            'version' => $resolved['version'],
        ];
    }

    public function updateWeights(
        array $input,
        ?int $userId
    ): string {
        $rules = [
            'remarks' => ['nullable', 'string', 'max:255'],
        ];

        foreach (config('risk.models') as $model => $definition) {
            foreach ($definition['categories'] as $cat => $category) {
                $rules["weights.$model.$cat.weight"] = [
                    'required',
                    'numeric',
                    'between:0,1',
                ];

                foreach (
                    array_keys($category['indicators']) as $indicator
                ) {
                    $rules["weights.$model.$cat.indicators.$indicator"] = [
                        'required',
                        'numeric',
                        'between:0,1',
                    ];
                }
            }
        }

        Validator::make($input, $rules)->validate();

        $weights = RiskSetting::buildWeights($input['weights']);

        $errors = [];

        foreach ($weights as $model => $categories) {
            if (array_sum(array_column($categories, 'weight')) <= 0) {
                $errors["weights.$model"] =
                    config("risk.models.$model.label")
                    . ': at least one category weight must be greater than 0.';
            }

            foreach ($categories as $cat => $data) {
                if (array_sum($data['indicators']) <= 0) {
                    $label = config(
                        "risk.models.$model.categories.$cat.label"
                    );

                    $errors["weights.$model.$cat"] =
                        "$label: at least one indicator weight must be greater than 0.";
                }
            }
        }

        if (! empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        $latest = RiskSetting::latestVersion();

        if (
            RiskSetting::buildWeights($latest?->model_weights)
            == $weights
        ) {
            return 'unchanged';
        }

        $base = $latest
            ? $latest->only(RiskSetting::VALUE_FIELDS)
            : Arr::only(
                RiskSetting::defaults(),
                RiskSetting::VALUE_FIELDS
            );

        RiskSetting::create(array_merge($base, [
            'model_weights' => $weights,
            'user_id' => $userId,
            'remarks' => ($input['remarks'] ?? null)
                ?: 'Model weights updated',
        ]));

        return 'updated';
    }
}
