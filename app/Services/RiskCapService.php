<?php

namespace App\Services;

use App\Models\RiskCap;
use Illuminate\Support\Facades\Auth;

class RiskCapService
{
    public function getData(int $id)
    {
        $item = RiskCap::findOrFail($id);
        return $item;
    }

    public function update(array $data, int $id)
    {
        $item = RiskCap::findOrFail($id);
        $item->update($data);

        return $item;
    }
}
