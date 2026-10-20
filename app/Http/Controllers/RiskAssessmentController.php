<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiskAssesment\Store;
use App\Models\Contractor;
use App\Models\RiskAssessment;
use App\Services\RiskAssessmentService;
use App\Services\AiRecommendationService;

class RiskAssessmentController extends Controller
{
    public function __construct(
        protected RiskAssessmentService $service,
        protected AiRecommendationService $ai,
    ) {}

    public function index()
    {
        $items = RiskAssessment::with('contractor')->latest()->paginate(10);

        return view('Pages.RiskAssesment.index', compact('items'));
    }

    public function create()
    {
        // Adjust the column name if your contractors table differs.
        $contractors = Contractor::orderBy('business_name')->pluck('business_name', 'id')->all();

        return view('Pages.RiskAssesment.create', compact('contractors'));
    }

    public function store(Store $request)
    {

        $assessment = $this->service->assessAndStore($request->validated(), $request->user()?->id);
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

    public function delete($id)
    {
        try {
            $this->service->delete($id);

            return redirect()->route('risk-assessment.index')->with('success', 'Assessment deleted.');
        } catch (\Throwable $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }
}
