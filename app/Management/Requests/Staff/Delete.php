<?php

namespace App\Management\Requests\Staff;

use App\Roles\Services\RoleHierarchy;

class Delete extends \App\Core\Requests\FormRequest {
    public function rules( ) {
        return [] ; // No validation rules for delete
    }

    /**
     * Determine if the user is authorized to delete this staff member.
     * Validates hierarchy permissions.
     */
    public function authorize( ) : bool {
        $currentUser = $this -> user( 'staff' ) -> load( 'roles' );
        $targetStaff = $this -> route( 'Staff' ) -> load( 'roles' );

        // Validate hierarchy permissions
        try {
            RoleHierarchy::validateDeletion( $currentUser , $targetStaff );
            return true;
        } catch ( \Throwable $e ) {
            RoleHierarchy::logViolationAttempt( $currentUser , 'delete_staff', [
                'target_staff_id' => $targetStaff -> id ,
                'target_role' => RoleHierarchy::getUserHighestRole( $targetStaff ),
                'error' => $e -> getMessage( ),
            ] );
            throw $e;
        }
    }
}
