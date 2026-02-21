<?php

namespace App\Roles\Repositories;

use App\Management\Models\Staff;
use App\Roles\Models\Permission;
use App\Roles\Models\Role as Model;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Role extends \App\Core\Repositories\Repository {
    use \App\Core\Helpers\Result ;

    public function BaseQuery( ) : Builder {
        return Model::query( ) ;
    }

    public array $relations = [] ;
    public array $counters = ['permissions' , 'users'] ;

    protected string $guard = 'staff' ;

    public function filters( Builder $Query , array $Array = [] ) : Builder {
        $this -> WhenArrayExists ( 'guard_name', $Array , fn ( array $items ) => $Query -> whereIn( 'guard_name', $items ) ) ;
        $this -> WhenArrayExists ( 'category', $Array , fn ( array $items ) => $Query -> whereIn( 'category', $items ) ) ;
        $this -> WhenBoolExists  ( 'is_preset', $Array , fn ( bool  $items ) => $Query -> whereIn( 'is_preset', $items ) ) ;
        return parent::filters( $Query , $Array ) -> orderByRaw( "array_position( ARRAY [ 'Owner' , 'Admin' , 'Operator' , 'Viewer' ] , name ) ASC , name ASC " ) ;
    }

    public function createRole( array $payload , Staff $creator ) : Model {
        return DB::transaction( function ( ) use ( $payload , $creator ) {
            $role = Model::create( [
                'name' => $payload[ 'name'        ] ,
                'description' => $payload[ 'description' ] ?? null ,
                'guard_name' => $this -> guard ,
                'is_preset' => false ,
                'created_by' => $creator -> id ,
            ] ) ;

            $this -> syncPermissions( $role , $payload[ 'permissions' ] ) ;

            return $role -> loadCount( 'permissions' ) -> load( 'permissions' ) ;
        } ) ;
    }

    public function updateRole( Model $role , array $payload ) : Model {
        return DB::transaction( function ( ) use ( $role , $payload ) {
            $role -> update( collect( $payload ) -> only( ['name' , 'description'] ) -> filter( ) -> all( ) ) ;
            $this -> syncPermissions( $role , $payload[ 'permissions' ] ) ;
            return $role -> loadCount( 'permissions' ) -> load( 'permissions' ) ;
        } ) ;
    }

    public function delete( Model $role ) : void {
        if ( $role -> is_preset ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => ['Preset roles cannot be deleted.']
            ]);
        }

        if ( $role -> users -> count( ) > 0 ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => ['Cannot delete a role that is currently assigned to members.']
            ]);
        }

        $role -> delete( ) ;
    }

    public function syncPermissions( Model $role , array $permissions = [] ) : void {
        $role -> syncPermissions( Permission::whereIn( 'name', $permissions ) -> where( 'guard_name', $this -> guard ) -> get( ) ) ;
    }

    public function getAllPermissions( ) : \Illuminate\Database\Eloquent\Collection {
        return Permission::where( 'guard_name', $this -> guard )
            -> orderBy( 'domain' )
            -> orderBy( 'name' )
            -> get( ) ;
    }

    public function getPermissionsGroupedByDomain( ) : \Illuminate\Support\Collection {
        return $this -> getAllPermissions( ) -> groupBy( 'domain' ) ;
    }
}
