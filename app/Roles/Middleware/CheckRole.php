<?php

namespace App\Roles\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole {
    use \App\Core\Helpers\Result ;

    public function handle( Request $request , Closure $next , string ...$roles ) : Response {
        $user = $request -> user( 'staff' ) ;

        throw_if( ! $user , $this -> Unauthenticated( ) ) ;

        if ( ! $user -> hasAnyRole( $roles ) ) {
            return $this -> Errors( 'You do not have the required role to perform this action.', false , Response::HTTP_FORBIDDEN ) ;
        }

        return $next( $request ) ;
    }
}
