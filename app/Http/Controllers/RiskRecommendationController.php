<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiskRecommendation\Store;
use App\Models\Riskrecommendation;
use Illuminate\Http\Request;
use App\Services\RiskRecommendationService;

class RiskRecommendationController extends Controller
{
    protected RiskRecommendationService $service;

    public function __construct(RiskRecommendationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $categories = RiskRecommendation::categories();

        $items = RiskRecommendation::query()
            ->when(isset($categories[$request->category]), fn($q) => $q->where('category_key', $request->category))
            ->when(isset(RiskRecommendation::SEVERITIES[$request->severity]), fn($q) => $q->where('severity', $request->severity))
            ->when($request->filled('search'), fn($q) => $q->where('action', 'like', '%' . $request->search . '%'))
            ->orderBy('category_key')
            ->orderBy('severity')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('Pages.RiskRecommendation.index', compact('items', 'categories'));
    }

    public function create(Request $request)
    {
        return view('Pages.RiskRecommendation.create', [
            'categories'     => RiskRecommendation::categories(),
            'recommendation' => new RiskRecommendation([
                'category_key' => $request->category,
                'severity'     => $request->severity ?? 'moderate',
                'is_active'    => true,
            ]),
        ]);
    }

    public function store(Store $request)
    {
        try {
            $this->service->store($request->validated());

            return redirect()->route('risk-recommendations.index')->with('success', 'Recommendation successfully added.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $item = $this->service->getData($id);

            return view('Pages.RiskRecommendation.edit', ['categories' => RiskRecommendation::categories(), 'recommendation' => $item,]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Store $request, $id)
    {
        try {
            $this->service->update($request->validated(), $id);

            return redirect()->route('risk-recommendations.index')->with('success', 'Recommendation updated.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function delete($id)
    {
        try {
            $this->service->delete($id);

            return back()->with('success', 'Recommendation successfully deleted.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
