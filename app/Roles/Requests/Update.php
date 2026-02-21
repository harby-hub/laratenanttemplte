<?php

namespace App\Roles\Requests;

use Spatie\Permission\Models\Role;

class Update extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        throw_if( $this -> route( 'Role' ) -> is_preset , \Illuminate\Validation\ValidationException::withMessages( ['Role' => ['Preset roles cannot be modified.']] ) ) ;
        return [
            'name' => ['sometimes' , 'string' , 'max:50' , \Illuminate\Validation\Rule::unique( Role::class ) -> ignore( $this -> route( 'Role' ) )] ,
            'description' => ['nullable'  , 'string' , 'max:255'] ,
            'permissions' => ['sometimes' , 'array'  , 'min:1'] ,
            'permissions.*' => ['required'  , 'string' , 'exists:permissions ,name'] ,
        ] ;
    }
}
