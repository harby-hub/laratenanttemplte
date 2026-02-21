<?php

namespace App\Management\Requests\Staff;

use App\Roles\Services\RoleHierarchy;

class Create extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'email' => $this -> email( add : [\Illuminate\Validation\Rule::unique( \App\Management\Models\Staff::class )] ) ,
            'name' => ['required' , 'string' , 'max:50'] ,
            'phone' => ['nullable' , 'string' , 'max:50'] ,
            'role' => ['required' , 'string' , 'exists:roles ,name'] ,
        ] ;
    }

    /**
     * Determine if the user is authorized to create a new staff member.
     * Checks if user can invite with the specified role.
     */
    public function authorize( ) : bool {
        $currentUser = $this -> user( 'staff' ) -> load( 'roles' );
        $requestedRole = $this -> input( 'role' );

        // Validate invitation permissions
        try {
            RoleHierarchy::validateInvitation( $currentUser , $requestedRole );
            return true ;
        } catch ( \Throwable $e ) {
            RoleHierarchy::logViolationAttempt( $currentUser , 'invite_staff' , [
                'requested_role' => $requestedRole ,
                'error' => $e -> getMessage( ),
            ] );
            throw $e;
        }
    }
}
