<?php

namespace App\Auth\Requests;

class FindMyTenant extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( ) ,
            'request_id' => ['required' , 'string' , 'max:265'] ,
        ] ;
    }
}
