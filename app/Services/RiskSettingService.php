<?php

namespace App\Services;

use App\Models\RiskSetting;
use App\Models\RiskWeight;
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
            'user_id' => Auth::id(),
        ]);

        return $data;
    }

    public function getWeightsEditData(): array
    {
        $weightData = RiskWeight::resolved();

        return [
            'models' => config('risk.models'),
            'weights' => $weightData['weights'],
            'version' => $weightData['version'],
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

        $weights = RiskWeight::buildWeights($input['weights']);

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

        // Check if weights have changed
        $latestWeights = RiskWeight::getLatest();
        
        // Deep comparison with rounded values for floating point precision
        $weightsChanged = false;
        
        foreach ($weights as $model => $categories) {
            if (!isset($latestWeights[$model])) {
                $weightsChanged = true;
                break;
            }
            
            foreach ($categories as $cat => $data) {
                if (!isset($latestWeights[$model][$cat])) {
                    $weightsChanged = true;
                    break 2;
                }
                
                // Check category weight
                $oldCatWeight = $latestWeights[$model][$cat]['weight'];
                $newCatWeight = $data['weight'];
                
                if (abs($oldCatWeight - $newCatWeight) > 0.00001) {
                    $weightsChanged = true;
                    break 2;
                }
                
                // Check indicator weights
                foreach ($data['indicators'] as $indicator => $weight) {
                    if (!isset($latestWeights[$model][$cat]['indicators'][$indicator])) {
                        $weightsChanged = true;
                        break 3;
                    }
                    
                    $oldWeight = $latestWeights[$model][$cat]['indicators'][$indicator];
                    
                    if (abs($oldWeight - $weight) > 0.00001) {
                        $weightsChanged = true;
                        break 3;
                    }
                }
            }
        }
        
        if (!$weightsChanged) {
            return 'unchanged';
        }

        // Create new version in RiskWeight table
        RiskWeight::createVersion(
            weights: $weights,
            userId: $userId,
            remarks: ($input['remarks'] ?? null) ?: 'Model weights updated'
        );

        return 'updated';
    }
}
