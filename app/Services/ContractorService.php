<?php

namespace App\Services;

use App\Models\Contractor;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ContractorService
{
    public function getall()
    {
        return Contractor::all();
    }

    public function getDetails($id)
    {
        return Contractor::findOrFail($id);
    }

    public function store(array $data)
    {
        if (isset($data['logo']) && $data['logo']->isValid()) {
            $imgPath = $data['logo']->store('BusinessLogo', 'public');
            $data['logo'] = '/storage/' . $imgPath;
        }


        $contractor = Contractor::create($data);

        return $contractor;
    }

    public function update(array $data, int $id)
    {
        $contractor = Contractor::findOrFail($id);

        if (isset($data['logo']) && $data['logo']->isValid()) {

            if ($contractor->logo) {
                $oldPath = str_replace('/storage/', '', $contractor->logo);
                Storage::disk('public')->delete($oldPath);
            }

            $imgPath = $data['logo']->store('BusinessLogo', 'public');
            $data['logo'] = '/storage/' . $imgPath;
        }

        $contractor->update($data);

        return $contractor->fresh();
    }

    public function delete(int $id)
    {
        $contractor = Contractor::findOrFail($id);

        if ($contractor->logo) {
            $oldPath = str_replace('/storage/', '', $contractor->logo);
            Storage::disk('public')->delete($oldPath);
        }

        $contractor->delete();

        return $contractor;
    }
}
