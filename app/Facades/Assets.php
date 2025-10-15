<?php

namespace App\Facades;

use App\Support\AssetHelper;
use Illuminate\Support\Facades\Facade;
 
class Assets extends Facade
{
    public static function getFacadeAccessor()
    {
        return AssetHelper::class;
    }
}