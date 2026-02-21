<?php

namespace App\Core\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole {
    public function handle( Request $request , Closure $next , string ...$roles ) : Response {
        $user = $request -> user( 'staff' ) ;

        if ( ! $user ) {
            return response( ) -> json( [
                'status' => ['message' => 'Unauthenticated.' , 'check' => false] ,
            ], Response::HTTP_UNAUTHORIZED ) ;
        }

        if ( ! $user -> hasAnyRole( $roles ) ) {
            return response( ) -> json( [
                'status' => ['message' => 'You do not have the required role to perform this action.' , 'check' => false] ,
            ], Response::HTTP_FORBIDDEN ) ;
        }

        return $next( $request ) ;
    }
}
