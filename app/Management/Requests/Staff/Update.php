<?php

namespace App\Management\Requests\Staff;

use App\Roles\Services\RoleHierarchy;

class Update extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'phone' => ['required' , 'string' , 'max:50']
        ] ;
    }

    /**
     * Determine if the user is authorized to make this request.
     * Checks hierarchy permissions for modifying another user.
     */
    public function authorize( ) : bool {
        $currentUser = $this -> user( 'staff' ) -> load( 'roles' );
        $targetStaff = $this -> route( 'Staff' );

        // User can always update their own profile
        if ( $currentUser -> id === $targetStaff -> id ) {
            return true;
        }

        // Check hierarchy permissions for modifying another user
        $targetStaff -> load( 'roles' );

        if ( ! RoleHierarchy::canModifyUser( $currentUser , $targetStaff ) ) {
            RoleHierarchy::logViolationAttempt( $currentUser , 'update_staff', [
                'target_staff_id' => $targetStaff -> id ,
                'target_role' => RoleHierarchy::getUserHighestRole( $targetStaff ),
            ] );
            return false;
        }

        return true;
    }

    /**
     * Get custom authorization error message
     */
    protected function failedAuthorization( ) {
        throw \Illuminate\Validation\ValidationException::withMessages([
            'permission' => ['You do not have permission to modify this user. You can only modify users with lower privilege levels.']
        ]);
    }
}
