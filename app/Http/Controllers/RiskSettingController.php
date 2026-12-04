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

    public function update(Store $request)
    {
        try {
            $this->service->update($request->validated());

            return redirect()->route('risk-settings.edit')->with('success', 'Risk settings updated. The new version is now active.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
