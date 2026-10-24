<?php

namespace App\Http\Controllers;

use App\Models\RiskAssessment;
use App\Models\RiskLevel;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('welcome');
    }

    public function dashboard()
    {
        $items = RiskAssessment::where('user_id', Auth::id())->latest()->limit(5)->get();
        $riskColors = RiskLevel::colorMap();

        return view('Pages.dashboard', compact('items', 'riskColors'));
    }
}
