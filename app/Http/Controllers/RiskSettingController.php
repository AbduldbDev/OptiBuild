<?php

namespace App\Http\Controllers;

use App\Models\RiskSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RiskSettingController extends Controller
{
    public function edit()
    {
        $current = RiskSetting::latestVersion() ?? new RiskSetting(RiskSetting::defaults());
        $history = RiskSetting::with('user')->latest('id')->paginate(10);

        return view('Pages.RiskSettings.edit', compact('current', 'history'));
    }

    /** Never edits a row: every change inserts a new version. */
    public function update(Request $request)
    {
        $data = $request->validate([
            'r_squared_disruption'      => ['required', 'numeric', 'between:0,1'],
            'r_squared_cost'            => ['required', 'numeric', 'between:0,1'],
            'r_squared_strong'          => ['required', 'numeric', 'between:0,1', 'gte:r_squared_moderate'],
            'r_squared_moderate'        => ['required', 'numeric', 'between:0,1'],
            'overall_weight_disruption' => ['required', 'numeric', 'between:0,1'],
            'overall_weight_cost'       => ['required', 'numeric', 'between:0,1'],
            'recommendation_threshold'  => ['required', 'integer', 'between:0,100'],
            'high_threshold'            => ['required', 'integer', 'between:0,100', 'gt:recommendation_threshold'],
            'remarks'                   => ['nullable', 'string', 'max:255'],
        ]);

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

        RiskSetting::create($data + ['user_id' => $request->user()?->id]);

        return redirect()->route('risk-settings.edit')
            ->with('success', 'Risk settings updated. The new version is now active.');
    }
}
