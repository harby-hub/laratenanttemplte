<?php

namespace App\Roles\Controllers;

use App\Roles\Models\Role as Model;
use App\Roles\Resources\Collection;
use App\Roles\Resources\Resource;
use Illuminate\Http\Request;



class Role extends \App\Core\Controllers\Controller {
    public function __construct( public \App\Roles\Repositories\Role $repo ) {
    }

    public function index( Request $Request ) : Collection {
        return Collection::make( $this -> repo -> query( $Request -> all( ) ) -> paginate( $Request -> input( 'first', 15 ) ) ) ;
    }

    public function store( \App\Roles\Requests\Create $Request ) : Resource {
        return Resource::make( $this -> repo -> createRole( $Request -> validated( ), $Request -> user( 'staff' ) ) ) ;
    }

    public function show( int $Role ) : Resource {
        return Resource::make( $this -> repo -> query( ) -> find( $Role ) ) ;
    }

    public function update( Model $Role , \App\Roles\Requests\Update $Request ) : Resource {
        return Resource::make( $this -> repo -> updateRole( $Role , $Request -> validated( ) ) ) ;
    }

    public function destroy( Model $Role ) {
        $this -> repo -> delete( $Role ) ;
        return $this -> ok( ) ;
    }

    public function permissions( ) {
        return response( ) -> json( [
            'status' => ['message' => 'Successful.' , 'check' => true] ,
            'data' => $this -> repo -> getPermissionsGroupedByDomain( ) ,
        ] ) ;
    }
}
