<?php

namespace App\Management\Requests\Staff;

use App\Roles\Services\RoleHierarchy;

class ChangeRole extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [
            'role' => ['required' , 'string' , 'exists:roles ,name'] ,
        ] ;
    }

    /**
     * Determine if the user is authorized to change this staff member's role.
     * Validates hierarchy permissions.
     */
    public function authorize( ) : bool {
        $currentUser = $this -> user( 'staff' ) -> load( 'roles' );
        $targetStaff = $this -> route( 'Staff' ) -> load( 'roles' );
        $newRole = $this -> input( 'role' );

        // Validate hierarchy permissions
        try {
            RoleHierarchy::validateRoleChange( $currentUser , $targetStaff , $newRole );
            return true;
        } catch ( \Throwable $e ) {
            RoleHierarchy::logViolationAttempt( $currentUser , 'change_role', [
                'target_staff_id' => $targetStaff -> id ,
                'target_current_role' => RoleHierarchy::getUserHighestRole( $targetStaff ),
                'requested_new_role' => $newRole ,
                'error' => $e -> getMessage( ),
            ] );
            throw $e;
        }
    }
}
