<?php

namespace App\Services;

use App\Models\Riskrecommendation;
use Illuminate\Support\Facades\Auth;


class RiskRecommendationService
{

    public function getData(int $id)
    {
        $item = RiskRecommendation::findOrFail($id);

        return $item;
    }

    public function store(array $data)
    {
        $item = RiskRecommendation::create($data + [
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return $item;
    }

    public function update(array $data, int $id)
    {
        $item = RiskRecommendation::findOrFail($id);
        $item->update($data + ['updated_by' => Auth::id()]);

        return $item;
    }

    public function delete(int $id)
    {

        $item = RiskRecommendation::findOrFail($id);
        $item->delete();

        return $item;
    }
}
