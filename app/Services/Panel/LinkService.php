<?php

namespace App\Services\Panel;

use App\Http\Requests\Panel\LinkRequest;
use App\Models\Link;
use App\Models\LinksModel;

class LinkService
{

    public function create($linkData)
    {

        $linkSave = LinksModel::create($linkData->only('link'));
        if ($linkSave) {
            $linkSave->options()->create($linkData->only('kredi', 'yontem', 'kod', 'da', 'pa', 'spam'));
            return true;
        }
    }

    public function update($linkData)
    {
        $link = LinksModel::find($linkData->id);
        if ($link) {
            $link->update($linkData->only('link', 'status'));
            $link->options()->update(request()->only('kredi', 'yontem', 'kod', 'da', 'pa', 'spam'));
            return true;
        }
    }
}
