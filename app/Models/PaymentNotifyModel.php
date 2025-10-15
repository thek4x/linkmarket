<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentNotifyModel extends Model
{
    //

    protected $table = 'payment_notify';
    protected $guarded  = [];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(PackagesModel::class, 'package_id', 'id');
    }
}
