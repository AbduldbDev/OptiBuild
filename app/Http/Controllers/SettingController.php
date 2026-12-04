<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RiskRecommendation;
use App\Models\RiskLevel;
use App\Models\RiskCap;
use App\Models\RiskSetting;
use Illuminate\Support\Carbon;

class SettingController extends Controller
{
    public function settings()
    {
        $settings = RiskSetting::latest('id')->first();
        $weights = \App\Models\RiskWeight::latestVersion();

        $lastUpdated = fn($model) => $model::latest('updated_at')->first()?->updated_at;
        $lastWeightUpdate = $weights > 0 
            ? \App\Models\RiskWeight::where('version', $weights)->latest('updated_at')->first()?->updated_at
            : null;

        return view('Pages.Settings.configurations', [
            'stats' => [
                'weights' => $weights > 0 ? 'Version #' . $weights : null,
                'rsquared' => $settings
                    ? 'R² ' . number_format($settings->r_squared_disruption, 2) . ' / ' . number_format($settings->r_squared_cost, 2)
                    : null,
                'recommendations' => RiskRecommendation::count(),
                'levels' => RiskLevel::count(),
                'caps' => RiskCap::count(),
                'updated' => [
                    'weights' => $lastWeightUpdate,
                    'rsquared' => $settings?->created_at,
                    'recommendations' => $lastUpdated(RiskRecommendation::class),
                    'levels' => $lastUpdated(RiskLevel::class),
                    'caps' => $lastUpdated(RiskCap::class),
                ],
            ],
        ]);
    }
}
