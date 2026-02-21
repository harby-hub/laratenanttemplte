<?php

namespace App\Core\Models;

class Dashboard extends Auth {
    public $fillable = [
        'name'       ,
        'routes'     ,
        'statistics' ,
        'api_token'
    ] ;

    public $casts = [
        'routes' => 'collection' ,
        'statistics' => 'collection' ,
    ] ;
}
