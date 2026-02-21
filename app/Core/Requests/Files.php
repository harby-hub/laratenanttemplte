<?php

namespace App\Core\Requests;

class Files extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'files' => ['required' , 'array'] ,
            'files.*.name' => ['required' , 'string'] ,
            'files.*.extension' => ['required' , 'string'] ,
            'files.*.mimetype' => ['required' , 'string'] ,
        ] ;
    }
}
