<?php

namespace App\Management\Models;

class Staff extends \App\Core\Models\User {
    protected string $guard_name = 'staff';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'last_active_at',
        'invited_by',
    ];

    protected $casts = [
        'last_active_at' => 'datetime' ,
    ];
}
