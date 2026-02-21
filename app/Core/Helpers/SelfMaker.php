<?php

namespace App\Core\Helpers;

trait SelfMaker {
    static function instance( ) : static {
        return \Illuminate\Support\Facades\App::make( static::class ) ;
    }
}
