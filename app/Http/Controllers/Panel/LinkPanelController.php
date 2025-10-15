<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\LinkRequest;
use App\Models\LinksModel;
use App\Services\Panel\LinkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class LinkPanelController extends Controller
{
    //

    public function __construct(public LinkService $linkService) {}
    public function index()
    {
        return view('panel.link.list');
    }

    public function show() {}

    public function create()
    {
        return view('panel.link.add');
    }

    public function edit(LinksModel $link)
    {
        $link->load('options');
        return view('panel.link.add', compact('link'));
    }
    public function store(LinkRequest $request)
    {
        $createData = $this->linkService->create($request);
        if ($createData) {
            return response()->json(['status' => 'success', 'message' => 'Link başarıyla eklendi.']);
        }
    }

    public function update(LinkRequest $request, LinksModel $link)
    {        
        $updateData = $this->linkService->update($link);
        if ($updateData) {
            return response()->json(['status' => 'success', 'message' => 'Link başarıyla güncellendi.']);
        }
    }

    public function delete(LinksModel $link)
    {
        $link->delete();
        return redirect()->route('panel.links.index')->with('success', 'Link başarıyla silindi.');
    }
}
