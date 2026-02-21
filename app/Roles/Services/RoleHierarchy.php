<?php

namespace App\Roles\Services;

use App\Management\Models\Staff;

class RoleHierarchy  extends \App\Core\Support\service {
    const HIERARCHY = [
        'Viewer'   => 1,
        'Operator' => 2,
        'Admin'    => 3,
        'Owner'    => 4,
    ];

    const RESTRICTED_ROLES = ['Operator', 'Viewer'];

    public static function getLevel( string $roleName ) : int {
        return self::HIERARCHY[$roleName] ?? 0;
    }

    public static function canAccessTeamManagement( Staff $user ) : bool {
        $roles = $user -> getRoleNames( )->toArray( );

        foreach ( $roles as $role ) if ( in_array( $role , self::RESTRICTED_ROLES ) ) return false;

        return $user->hasPermissionTo( 'view_team' );
    }

    public static function canModifyUser( Staff $actor , Staff $target ) : bool {
        if ( $actor -> id === $target -> id ) return false;

        return self::getUserLevel( $actor ) > self::getUserLevel( $target ) ;
    }

    public static function canAssignRole( Staff $actor , string $roleName ) : bool {
        return self::getUserLevel( $actor ) > self::getLevel( $roleName );
    }

    public static function canInviteWithRole( Staff $actor , string $roleName ) : bool {
        return self::canAssignRole( $actor , $roleName );
    }

    public static function getUserLevel( Staff $user ) : int {
        $roles = $user->getRoleNames( );
        $maxLevel = 0;

        foreach ( $roles as $roleName ) {
            $level = self::getLevel( $roleName );
            if ( $level > $maxLevel ) {
                $maxLevel = $level;
            }
        }

        return $maxLevel;
    }

    public static function getUserHighestRole( Staff $user ) : ?string {
        $roles = $user->getRoleNames( );
        $highestRole = null;
        $maxLevel = 0;

        foreach ( $roles as $roleName ) {
            $level = self::getLevel( $roleName );
            if ( $level > $maxLevel ) {
                $maxLevel = $level;
                $highestRole = $roleName;
            }
        }

        return $highestRole;
    }

    /**
     * Check if changing target's role would leave organization without Owner
     */
    public static function wouldRemoveLastOwner( Staff $target , string $newRole ) : bool {
        // Only relevant if target currently has Owner role
        if ( ! $target -> hasRole( 'Owner' ) ) return false;

        // If new role is still Owner , no problem
        if ( $newRole === 'Owner' ) return false;

        // Count total Owners in organization
        $ownerCount = Staff::role( 'Owner' )->count( );

        // Would remove last owner if only one exists
        return $ownerCount <= 1;
    }

    /**
     * Check if deleting target would leave organization without Owner
     */
    public static function wouldRemoveLastOwnerByDeletion( Staff $target ) : bool {
        if ( ! $target -> hasRole( 'Owner' ) ) return false ;
        return Staff::role( 'Owner' ) -> count( ) <= 1 ;
    }

    /**
     * Get roles that user can assign
     */
    public static function getAssignableRoles( Staff $actor ) : array {
        $actorLevel = self::getUserLevel( $actor );
        $assignableRoles = [];

        foreach ( self::HIERARCHY as $roleName => $level ) if ( $level < $actorLevel ) $assignableRoles[] = $roleName;

        return $assignableRoles;
    }

    /**
     * Validate role change and throw exception if invalid
     */
    public static function validateRoleChange( Staff $actor , Staff $target , string $newRole ) : void {

        throw_if( ! self::canModifyUser( $actor , $target ) , \Illuminate\Validation\ValidationException::withMessages( [ 'Role' => [
            'You do not have permission to modify this user. You can only modify users with lower privilege levels.'
        ] ] ) ) ;

        throw_if( ! self::canAssignRole( $actor , $newRole ) , \Illuminate\Validation\ValidationException::withMessages( [ 'Role' => [
            'You cannot assign this role. You can only assign roles below your own privilege level.'
        ] ] ) ) ;

        throw_if( self::wouldRemoveLastOwner( $target , $newRole ) , \Illuminate\Validation\ValidationException::withMessages( [ 'Role' => [
            'Cannot change role. Organization must have at least one Owner.'
        ] ] ) ) ;
    }

    /**
     * Validate invitation and throw exception if invalid
     */
    public static function validateInvitation( Staff $actor , string $role ) : void {
        throw_if(
            ! self::canInviteWithRole( $actor , $role ) ,
            \Illuminate\Validation\ValidationException::withMessages( [ 'Role' => [
                'You cannot invite users with this role. You can only invite users with roles below your own privilege level.'
            ] ] )
        ) ;
    }

    /**
     * Validate user deletion and throw exception if invalid
     */
    public static function validateDeletion( Staff $actor , Staff $target ) : void {
        throw_if( ! self::canModifyUser( $actor , $target ) , \Illuminate\Validation\ValidationException::withMessages( [ 'Role' => [
            'You do not have permission to delete this user. You can only delete users with lower privilege levels.'
        ] ] ) ) ;
        throw_if( self::wouldRemoveLastOwnerByDeletion( $target ) , \Illuminate\Validation\ValidationException::withMessages( [ 'Role' => [
            'Cannot delete user. Organization must have at least one Owner.'
        ] ] ) ) ;
    }

    /**
     * Log role hierarchy violation attempt
     */
    public static function logViolationAttempt( Staff $actor , string $action , array $details = [] ) : void {
        \App\Core\Support\Logger::instance( ) -> Log( 'Role hierarchy violation attempt', [
            'actor_id'    => $actor -> id                       ,
            'actor_email' => $actor -> email                    ,
            'actor_role'  => self::getUserHighestRole( $actor ) ,
            'action'      => $action                            ,
            'details'     => $details                           ,
            'ip'          => request( ) -> ip( )                ,
            'user_agent'  => request( ) -> userAgent( )         ,
            'timestamp'   => now( ) -> toIso8601String( )       ,
        ] );
    }
}
