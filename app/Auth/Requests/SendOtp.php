<?php

namespace App\Auth\Requests;

use App\Auth\Enums\OtpPurpose;
use Illuminate\Validation\Rules\Enum;

class SendOtp extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( 'required_without:phone' ) ,
            'phone' => ['required_without:email' , 'string'] ,
            'for' => ['required' , new Enum( OtpPurpose::class )] ,
        ] ;
    }
}
