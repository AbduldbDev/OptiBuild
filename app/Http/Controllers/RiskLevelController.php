<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiskLevel\Store;
use App\Services\RiskLevelService;
use App\Models\RiskLevel;

class RiskLevelController extends Controller
{
    protected RiskLevelService $service;
    public function __construct(RiskLevelService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        try {
            $data = $this->service->getIndexData();

            return view('Pages.RiskLevel.index', $data);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create()
    {
        return view('Pages.RiskLevel.create', ['level' => new RiskLevel(['color' => 'gray'])]);
    }

    public function edit($id)
    {
        try {
            $item = $this->service->getData($id);

            return view('Pages.RiskLevel.edit', ['level' => $item]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store(Store $request)
    {
        try {
            $this->service->store($request->validated());

            return redirect()->route('risk-levels.index')->with('success', 'Risk level added successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function update(Store $request, $id)
    {
        try {
            $this->service->update($request->validated(), $id);

            return redirect()->route('risk-levels.index')->with('success', 'Risk level updated successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function delete($id)
    {
        try {
            $this->service->delete($id);

            return back()->with('success', 'Risk level deleted successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
