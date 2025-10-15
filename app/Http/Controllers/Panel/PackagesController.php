<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\PackagesModel;
use App\Services\Panel\PackageService;
use Illuminate\Http\Request;

class PackagesController extends Controller
{

    public function __construct(public PackageService $service) {}
    public function index()
    {
        $list = $this->service->listPackages();
        return view('panel.packages.list', compact('list'));
    }

    public function create()
    {
        $viewInfo = [
            'type' => 'edit',
            'method' => 'POST',
            'route' => route('panel.packages.store')
        ];
        return view('panel.packages.form',compact('viewInfo'));
    }

    public function show(PackagesModel $package)
    {
        $viewInfo = [
            'type' => 'edit',
            'method' => 'PUT',
            'route' => route('panel.packages.update', $package->id)
        ];
        return view('panel.packages.form', compact('package', 'viewInfo'));
    }

    public function update(Request $request, PackagesModel $package)
    {
        $this->service->updatePackage($package);
        return response()->json(['status' => 'success', 'message' => 'Paket başarıyla güncellendi.']);
    }

    public function store(Request $request)
    {
        $this->service->createPackage($request);
        return response()->json(['status' => 'success', 'message' => 'Paket başarıyla eklendi.']);
    }

    public function delete(Request $request)
    {
        if ($request->ajax()) {
            $packages = PackagesModel::find($request->id);
            $packages->delete();
            return response()->json(['success' => 'Paket başarıyla silindi.']);
        }
    }
}
