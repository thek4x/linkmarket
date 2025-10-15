<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LinksModel extends Model
{
    //

    protected $table = 'links';
    protected $fillable = ['link', 'status'];

    public $timestamps = true;
    protected $casts = [
        'status' => 'boolean',
    ];

    public function options(): HasOne
    {
        return $this->hasOne(linkOptionsModel::class, 'link_id', 'id');
    }
}
