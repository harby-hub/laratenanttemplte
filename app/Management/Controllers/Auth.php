<?php

namespace App\Management\Controllers;

class Auth extends \App\Core\Controllers\Controller {
    public function __construct( public \App\Auth\Repositories\Auth $repo , public \App\Management\Repositories\Staff $Staff ) {
    }
}
