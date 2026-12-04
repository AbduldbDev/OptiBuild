<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RiskSettingService;

class RiskWeightController extends Controller
{
    protected RiskSettingService $service;

    public function __construct(RiskSettingService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $data = $this->service->getWeightsEditData();

        // Get version history - one record per version for display
        $latestVersion = \App\Models\RiskWeight::latestVersion();

        // Get one representative record per version (the first one created)
        $history = \App\Models\RiskWeight::query()
            ->select('version', 'user_id', 'remarks', 'created_at')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('risk_weights')
                    ->groupBy('version');
            })
            ->with('user:id,name')
            ->orderByDesc('version')
            ->paginate(10);

        $data['history'] = $history;
        $data['latestVersion'] = $latestVersion;

        return view('Pages.RiskWeights.index', $data);
    }

    public function update(Request $request)
    {
        try {
            $result = $this->service->updateWeights(
                $request->all(),
                $request->user()?->id
            );

            if ($result === 'unchanged') {
                return redirect()->route('risk-weights.index')->with('info', 'No changes detected. No new version was created.');
            }

            return redirect()->route('risk-weights.index')->with('success', 'Model weights updated. The new version is now active.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}
