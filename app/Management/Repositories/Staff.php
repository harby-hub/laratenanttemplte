<?php

namespace App\Management\Repositories;

use App\Management\Models\Staff as Model;
use Illuminate\Database\Eloquent\Builder;

class Staff extends \App\Core\Repositories\Repository {

    public function __construct( public \App\Auth\Repositories\Auth $Auth ) { }

    public function BaseQuery( ) : Builder {
        return Model::query( ) ;
    }

    public array $relations = ['roles.permissions'] ;
    public array $can_word_search_in = ['name' , 'email'] ;
    public array $can_sorted_by = ['id' , 'created_at' , 'name' , 'last_active_at'] ;
    public array $can_filterd_By = [
        ['key' => 'id'              , 'type' => 'number[]'] ,
        ['key' => 'role'            , 'type' => 'string'] ,
        ['key' => 'status'          , 'type' => 'string'] ,
        ['key' => 'created_at_from' , 'type' => 'dateTime:Y-m-d H:i:s'] ,
        ['key' => 'created_at_to'   , 'type' => 'dateTime:Y-m-d H:i:s'] ,
    ] ;

    public function filters( Builder $Query , array $Array = [] ) : Builder {
        $this -> WhenExists( 'role', $Array , fn ( string $role ) => $Query -> whereHas( 'roles', fn ( $q ) => $q -> whereRaw( 'LOWER(name) = ?', [strtolower( $role )] ) ) ) ;
        return parent::filters( $Query , $Array ) ;
    }

    public function create( array $payload ) : Model {
        return $this -> transaction( function ( ) use ( $payload ) {
            $staff = $this -> baseQuery( ) -> create( [
                'name'       => $payload[ 'name'     ]          ,
                'email'      => $payload[ 'email'    ]          ,
                'password'   => $payload[ 'password' ]          ,
                'phone'      => $payload[ 'phone'    ] ?? null  ,
                'invited_by' => auth    ( 'staff'    ) -> id( ) ,
            ] ) ;

            if ( ! empty( $payload[ 'role' ] ) ) {
                $staff -> assignRole( $payload[ 'role' ] ) ;
            }

            $inviter = auth( 'staff' ) -> user( ) ;
            $invitationUrl = $payload[ 'Landing_url' ] . '?route_link=' ;
            $expiresAt = now( ) -> addDays( 7 ) ;

            \Illuminate\Support\Facades\DB::afterCommit(
                fn ( ) =>
                \Illuminate\Support\Facades\Mail::to( $staff -> email )
                    -> send( new \App\Management\Mail\Staff\Create(
                        url              : $invitationUrl ,
                        name             : $payload[ 'name' ],
                        organizationName : tenant( 'id' ),
                        inviterName      : $inviter -> name ,
                        inviterRole      : $inviter -> roles -> first( ) ?-> name ?? 'Member',
                        role             : $payload[ 'role' ] ?? 'Viewer',
                        expiresAt        : $expiresAt -> format( 'F j , Y' ),
                        locale           : app()->getLocale(),
                    ) )
            ) ;
            return $this -> loudData( $staff -> refresh( ) ) ;
        } ) ;
    }

    public function changeRole( Model $staff , string $roleName , Model $assigner ) : Model {
        $this -> validateRoleHierarchy( $assigner , $staff , $roleName ) ;
        $oldRole = $staff -> roles -> first( ) ?-> name ;
        return $this -> transaction( function ( ) use ( $staff , $roleName , $oldRole , $assigner ) {
            $staff -> syncRoles( [$roleName] ) ;
            \Illuminate\Support\Facades\DB::afterCommit( fn ( ) => \Illuminate\Support\Facades\Mail::to( $staff -> email ) -> send( new \App\Management\Mail\Staff\RoleChanged( $staff -> name , $oldRole , $roleName , $assigner -> name , app()->getLocale() ) ) ) ;
            $this -> log( static::class . '@changeRole', [
                'staff_id' => $staff -> id     ,
                'old_role' => $oldRole         ,
                'new_role' => $roleName        ,
                'changed_by' => $assigner -> id  ,
            ] ) ;
            return $this -> loudData( $staff -> refresh( ) ) ;
        } ) ;
    }

    public function removeStaff( Model $staff , Model $remover ) : void {
        if ( ! $remover -> isAbove( $staff ) ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'permission' => ['You can only remove members below your role level.']
            ]);
        }
        if ( $staff -> isOwner( ) && Model::role( 'Owner' ) -> count( ) <= 1 ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'ownership' => ['Cannot remove the last Owner. Transfer ownership first.']
            ]);
        }

        $staffEmail = $staff -> email ;
        $staffName = $staff -> name  ;
        $roleName = $staff -> roles -> first( ) ?-> name ;

        // Revoke all Passport tokens
        $staff -> tokens( ) -> each( function ( $token ) {
            $token -> revoke( ) ;
            \Laravel\Passport\RefreshToken::where( 'access_token_id', $token -> id ) -> update( ['revoked' => true] ) ;
        } ) ;

        $staff -> delete( ) ;

        \Illuminate\Support\Facades\Mail::to( $staffEmail ) -> send( new \App\Management\Mail\Staff\Removed( $staffName , $roleName , app()->getLocale() ) ) ;

        $this -> log( static::class . '@removeStaff', [
            'removed_email' => $staffEmail     ,
            'removed_name' => $staffName      ,
            'removed_by' => $remover -> id  ,
        ] ) ;
    }

    public function transferOwnership( Model $currentOwner , Model $newOwner ) : Model {
        return $this -> transaction( function ( ) use ( $currentOwner , $newOwner ) {
            $newOwner -> syncRoles( ['Owner'] ) ;
            $currentOwner -> syncRoles( ['Admin'] ) ;
            return $this -> loudData( $newOwner -> refresh( ) ) ;
        } ) ;
    }

    protected function validateRoleHierarchy( Model $assigner , Model $target , string $newRole ) : void {
        $roleHierarchy = ['Viewer' => 1 , 'Operator' => 2 , 'Admin' => 3 , 'Owner' => 4] ;
        $assignerLevel = $assigner -> getRoleLevel( ) ;
        $newRoleLevel = $roleHierarchy[ $newRole ] ?? 0 ;

        // Cannot assign a role higher than or equal to your own (unless Owner)
        if ( ! $assigner -> isOwner( ) && $newRoleLevel >= $assignerLevel ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => ['You cannot assign a role equal to or higher than your own.']
            ]);
        }

        // Admin can only modify Operators and Viewers
        if ( $assigner -> isAdmin( ) && ! in_array( $newRole , ['Operator' , 'Viewer'] ) ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => ['Admins can only assign Operator or Viewer roles.']
            ]);
        }

        // Cannot modify someone above you
        if ( ! $assigner -> isAbove( $target ) && $assigner -> id !== $target -> id ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'permission' => ['You can only modify roles of members below your role level.']
            ]);
        }
    }
}
