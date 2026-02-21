<?php

namespace App\Auth\Requests;

class ResetPassword extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( 'required' ) ,
            'otp' => ['required' , 'string'] ,
            'password' => $this -> password( ) ,
            'auth_type' => $this -> auth_type( ) ,
        ] ;
    }
}
