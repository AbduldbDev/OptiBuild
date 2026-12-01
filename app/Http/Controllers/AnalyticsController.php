<?php

namespace App\Http\Controllers;

use App\Http\Requests\Analytics\Filter;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    protected AnalyticsService $service;

    public function __construct(AnalyticsService $service)
    {
        $this->service = $service;
    }

    public function index(Filter $request)
    {
        $data = $this->service->payload($request->user(), $request->filters());

        return view('Pages.Analytics.index', $data);
    }
}
