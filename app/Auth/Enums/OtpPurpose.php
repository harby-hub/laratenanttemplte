<?php

namespace App\Auth\Enums;

enum OtpPurpose : string {
    use \App\Core\Enums\Enum ;

    case registration = 'registration' ;
    case login = 'login' ;
    case reset_password = 'reset_password' ;
}
