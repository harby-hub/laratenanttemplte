<?php

namespace App\Core\Support;

use App\Core\Helpers;

abstract class service {

    use
        Helpers\Url ,
        Helpers\SelfMaker ,
        Helpers\Storage ,
        Helpers\logger
    ;

}
