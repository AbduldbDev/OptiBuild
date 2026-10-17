<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContractorService;
use App\Http\Requests\Contractor\Store;
use App\Http\Requests\Contractor\Update;

class ContractorController extends Controller
{
    protected ContractorService $service;

    public function __construct(ContractorService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $items = $this->service->getall();
        return view('Pages.Contractor.index', compact('items'));
    }

    public function show($id)
    {
        try {
            $details = $this->service->getDetails($id);

            return view('Pages.Contractor.show', compact('details'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create()
    {
        return view('Pages.Contractor.create');
    }

    public function edit($id)
    {
        try {
            $details = $this->service->getDetails($id);

            return view('Pages.Contractor.edit', compact('details'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store(Store $request)
    {
        try {
            $this->service->store($request->validated());

            return redirect()->route('contractor.index')->with('success', "Contractor added successfully");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Update $request, $id)
    {
        try {
            $this->service->update($request->validated(), $id);

            return redirect()->route('contractor.index')->with('success', "Contractor updated successfully");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->service->delete($id);

            return redirect()->route('contractor.index')->with("success", "Contractor deleted successfully");
        } catch (\Throwable $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }
}
