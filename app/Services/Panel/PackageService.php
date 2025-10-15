<?php

namespace App\Services\Panel;

use App\Models\PackagesModel;

class PackageService
{
    //

    public function listPackages()
    {
        return PackagesModel::all();
    }

    public function updatePackage(PackagesModel $packageData)
    {
        $packageData->update(request()->all());
        return $packageData;
    }

    public function createPackage($packageData)
    {
        $saveData = PackagesModel::create($packageData->all());
        return $saveData;
    }
}
