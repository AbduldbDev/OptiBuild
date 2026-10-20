<?php

namespace App\Http\Controllers;

use App\Models\RiskSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use App\Services\RiskSettingService;
use App\Http\Requests\RiskSetting\Store;


class RiskSettingController extends Controller
{
    protected RiskSettingService $service;

    public function __construct(RiskSettingService $service)
    {
        $this->service = $service;
    }

    public function edit()
    {
        $data = $this->service->getEditData();

        return view('Pages.RiskSettings.edit', $data);
    }

    public function update(Request $request)
    {
        try {
            $this->service->update($request->validated());

            return redirect()->route('risk-settings.edit')->with('success', 'Risk settings updated. The new version is now active.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('errors', $e->getMessage());
        }
    }

    public function editWeights()
    {
        return view('Pages.RiskSettings.weights', $this->service->getWeightsEditData());
    }

    public function updateWeights(Request $request)
    {
        try {
            $result = $this->service->updateWeights(
                $request->all(),
                $request->user()?->id
            );

            if ($result === 'unchanged') {
                return redirect()->route('risk-settings.weights.edit')->with('info', 'No changes detected. No new version was created.');
            }

            return redirect()->route('risk-settings.weights.edit')->with('success', 'Model weights updated. The new version is now active.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('errors', $e->getMessage());
        }
    }
}
