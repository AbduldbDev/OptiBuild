<?php

namespace App\Services;

use App\Models\RiskLevel;
use Illuminate\Support\Facades\Auth;
use Pest\Concerns\Retrievable;

class RiskLevelService
{
    public function getIndexData()
    {
        $items = RiskLevel::orderBy('max_score')->get();

        $previous = 0;
        $items->each(function ($level) use (&$previous) {
            $level->range_from = $previous === 0 ? 0 : $previous + 1;
            $previous = $level->max_score;
        });

        return compact('items');
    }

    public function getData(int $id)
    {
        $item = RiskLevel::findOrFail($id);

        return $item;
    }

    public function store(array $data)
    {
        $item = RiskLevel::create($data +
            [
                'updated_by' => Auth::id()
            ]);

        return $item;
    }

    public function update(array $data, int $id)
    {
        $item = RiskLevel::findOrFail($id);

        $item->update($data + [
            'updated_by' => Auth::id()
        ]);

        return $item;
    }


    public function delete(int $id)
    {
        $item = RiskLevel::findOrFail($id);

        if ($item->max_score == 100) {
            throw new \RuntimeException(
                'The top level (ending at 100) cannot be deleted. Edit it instead, or move its range by adding a new level that ends at 100 first.'
            );
        }

        $item->delete();

        return $item;
    }
}
