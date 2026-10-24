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

        $lastUpdated = fn($model) => $model::latest('updated_at')->first()?->updated_at;

        return view('Pages.Settings.configurations', [
            'stats' => [
                'model' => $settings
                    ? 'R² ' . number_format($settings->r_squared_disruption, 2) . ' / ' . number_format($settings->r_squared_cost, 2)
                    : null,
                'recommendations' => RiskRecommendation::count(),
                'levels' => RiskLevel::count(),
                'caps' => RiskCap::count(),
                'updated' => [
                    'model' => $settings?->created_at,
                    'recommendations' => $lastUpdated(RiskRecommendation::class),
                    'levels' => $lastUpdated(RiskLevel::class),
                    'caps' => $lastUpdated(RiskCap::class),
                ],
            ],
        ]);
    }
}
