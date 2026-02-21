<?php

namespace App\Core\Controllers;

abstract class Controller {
    use
        \App\Core\Helpers\InitTenant ,
        \App\Core\Helpers\Result ,
        \App\Core\Helpers\logger ,
        \App\Core\Helpers\Url ,
        \App\Core\Helpers\Storage
    ;
}
