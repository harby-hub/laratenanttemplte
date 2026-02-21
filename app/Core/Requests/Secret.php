<?php

namespace App\Core\Requests;

class Secret extends FormRequest {
    public function rules( ) {
        return [
            'Secret' => ['required' , 'string'] ,
        ] ;
    }
}
