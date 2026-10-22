<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiskAssesment\Store;
use App\Models\Contractor;
use App\Models\RiskAssessment;
use App\Models\RiskLevel;
use App\Services\RiskAssessmentService;
use App\Services\AiRecommendationService;
use Illuminate\Http\Request;

class RiskAssessmentController extends Controller
{
    public function __construct(
        protected RiskAssessmentService $service,
        protected AiRecommendationService $ai,
    ) {}

    public function index()
    {
        $items = RiskAssessment::with('contractor')
            ->latest()
            ->paginate(10);

        $riskColors = RiskLevel::colorMap();

        return view('Pages.RiskAssesment.index', compact(
            'items',
            'riskColors'
        ));
    }

    public function create()
    {
        // Adjust the column name if your contractors table differs.
        $contractors = Contractor::orderBy('business_name')->pluck('business_name', 'id')->all();

        $municipalities = array_combine(
            config('risk.laguna_municipalities'),
            config('risk.laguna_municipalities'),
        );

        return view('Pages.RiskAssesment.create', compact('contractors', 'municipalities'));
    }

    public function store(Store $request)
    {
        $assessment = $this->service->assessAndStore($this->payload($request), $request->user()?->id);
        $this->ai->generateFor($assessment);

        return redirect()
            ->route('risk-assessment.show', $assessment)
            ->with('success', 'Risk assessment completed and saved.');
    }

    public function show($id)
    {
        $item = RiskAssessment::findOrFail($id);
        $item->load('contractor');

        return view('Pages.RiskAssesment.show', ['assessment' => $item]);
    }

    public function closeOut(Request $request, $id)
    {
        $data = $request->validate([
            'actual_delay_days'           => ['required', 'integer', 'min:0'],
            'actual_cost_overrun_percent' => ['required', 'numeric', 'between:-100,1000'],
        ]);

        $this->service->closeOut((int) $id, $data);

        return redirect()
            ->route('risk-assessment.show', $id)
            ->with('success', 'Project outcome recorded.');
    }

    public function delete($id)
    {
        try {
            $this->service->delete($id);

            return redirect()->route('risk-assessment.index')->with('success', 'Assessment deleted.');
        } catch (\Throwable $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }


    protected function payload(Store $request): array
    {
        $data = $request->validated();

        $data['factors'] = collect(array_keys(config('risk.factors')))
            ->mapWithKeys(fn($key) => [$key => $data["factor_$key"] ?? null])
            ->all();

        $data['privacy_consent_at'] = now();

        return $data;
    }
}
