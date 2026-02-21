<?php

namespace App\Auth\Requests;

class registration extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'name' => ['required' , 'alpha_dash:ascii' , 'max:255'] ,
            'phone' => ['sometimes' , 'nullable' , 'string' , 'max:50'] ,
            'email' => $this -> email( ) ,
            'password' => $this -> password( ) ,
            'auth_type' => $this -> auth_type( ) ,
            'otp' => ['required' , 'string'] ,
        ] ;
    }
}
