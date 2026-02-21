<?php

namespace App\Roles\Requests;

use Spatie\Permission\Models\Role;

class Create extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'name' => ['required' , 'string' , 'max:50' , \Illuminate\Validation\Rule::unique( Role::class )] ,
            'description' => ['nullable' , 'string' , 'max:255'] ,
            'permissions' => ['required' , 'array'  , 'min:1'] ,
            'permissions.*' => ['required' , 'string' , 'exists:permissions ,name'] ,
        ] ;
    }
}
