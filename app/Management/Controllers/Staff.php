<?php

namespace App\Management\Controllers;

use App\Management\Models\Staff as Model;
use App\Management\Resources\Staff\Collection;
use App\Management\Resources\Staff\Resource;
use Illuminate\Http\Request;

/**
 * Staff Management Controller
 *
 * @see Documentation: DOCUMENTATION.md - Validation Strategy
 */
class Staff extends \App\Core\Controllers\Controller {
    public function __construct( public \App\Management\Repositories\Staff $repo ) {
    }

    public function index( Request $Request ) : Collection {
        return Collection::make( $this -> repo -> query( $Request -> all( ), true ) -> paginate( $Request -> input( 'first', 15 ) ) ) ;
    }

    public function show( Model $Staff ) : Resource {
        return Resource::make( $this -> repo -> loudData( $Staff ) ) ;
    }

    public function store( \App\Management\Requests\Staff\Create $Request ) : Resource {
        return Resource::make( $this -> repo -> create( $Request -> validated( ) ) ) ;
    }

    public function update( Model $Staff , \App\Management\Requests\Staff\Update $Request ) : Resource {
        return Resource::make( $this -> repo -> update( $Staff , $Request -> validated( ) ) ) ;
    }

    public function destroy( Model $Staff , \App\Management\Requests\Staff\Delete $Request ) {
        $this -> repo -> removeStaff( $Staff , $Request -> user( 'staff' ) ) ;
        return $this -> ok( ) ;
    }

    public function changeRole( Model $Staff , \App\Management\Requests\Staff\ChangeRole $Request ) : Resource {
        return Resource::make( $this -> repo -> changeRole( $Staff , $Request -> validated( 'role' ), $Request -> user( 'staff' ) ) ) ;
    }

    public function transferOwnership( Model $Staff , Request $Request ) : Resource {
        $currentUser = $Request -> user( 'staff' ) -> load( 'roles' );
        if ( ! $currentUser -> isOwner( ) ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'permission' => ['Only Owners can transfer ownership.']
            ]);
        }
        return Resource::make( $this -> repo -> transferOwnership( $currentUser , $Staff ) ) ;
    }
}
