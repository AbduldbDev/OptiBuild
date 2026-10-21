<?php

namespace App\Http\Controllers;

use App\Models\RiskCap;
use App\Services\RiskCapService;
use App\Http\Requests\RiskCap\Update;

class RiskCapController extends Controller
{
    protected RiskCapService $service;
    public function __construct(RiskCapService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $items = RiskCap::query()->orderBy('id')->get();

        return view('Pages.RiskCap.index', compact('items'));
    }

    public function edit($id)
    {
        try {
            $item = $this->service->getData($id);

            return view('Pages.RiskCap.edit', compact('item'));
        } catch (\Throwable $e) {
            return redirect()->back()->with("errors", $e->getMessage());
        }
    }

    public function update(Update $request, $id)
    {
        try {
            $this->service->update($request->validated(), $id);

            return redirect()->route('risk-caps.index')->with('success', "Risk cap updated successfully.");
        } catch (\Throwable $e) {
            return redirect()->back()->with("errors", $e->getMessage());
        }
    }
}
