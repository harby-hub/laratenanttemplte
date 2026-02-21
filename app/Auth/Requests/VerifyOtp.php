<?php

namespace App\Auth\Requests;

class VerifyOtp extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( 'required_without:phone' ) ,
            'phone' => ['required_without:email' , 'string'] ,
            'otp' => ['required' , 'string'] ,
        ] ;
    }
}
