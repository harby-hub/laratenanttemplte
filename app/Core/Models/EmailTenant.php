<?php

namespace App\Core\Models;

class EmailTenant extends \Illuminate\Database\Eloquent\Relations\Pivot {
    protected $table = 'email_tenant' ;
    public $timestamps = false;
}
