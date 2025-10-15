<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class linkOptionsModel extends Model
{

    protected $table = 'link_options';
    protected $fillable = ['link_id', 'kredi', 'yontem', 'kod', 'da', 'pa', 'spam'];
    public $timestamps = false;


    public function link()
    {
        return $this->belongsTo(LinksModel::class, 'link_id', 'id');
    }
}
