<?php

namespace App\Auth\Requests;

class login extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( ) ,
            'password' => $this -> password( ) ,
            'auth_type' => $this -> auth_type( ) ,
            'otp' => ['required' , 'string'] ,
        ] ;
    }
}
