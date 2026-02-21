<?php

namespace App\Core\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\Access\Authorizable;

abstract class Auth extends Model implements AuthenticatableContract , AuthorizableContract , CanResetPasswordContract {
    use Authenticatable , Authorizable , CanResetPassword , MustVerifyEmail;
    /** @use HasFactory<\Database\Factories\UserFactory> */

    use
        \Illuminate\Database\Eloquent\Factories\HasFactory ,
        \Spatie\Permission\Traits\HasRoles ,
        \Illuminate\Notifications\Notifiable
    ;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string , string>
     */
    protected function casts( ) : array {
        return [
            'password' => 'hashed',
        ];
    }
}
