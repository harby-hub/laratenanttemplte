<?php

namespace App\Auth\Requests;

class Update extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( 'sometimes', [\Illuminate\Validation\Rule::unique( 'staff', 'email' ) -> ignore( $this -> user( ) -> email , 'email' )] ) ,
            'phone' => ['sometimes' , 'string' , 'max:50'] ,
            'name' => ['sometimes' , 'string' , 'max:50'] ,
            'password' => $this -> password( 'sometimes' ) ,
        ] ;
    }
}
