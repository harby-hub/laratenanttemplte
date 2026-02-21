<?php

namespace App\Core\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission {
    public function handle( Request $request , Closure $next , string ...$permissions ) : Response {
        $user = $request -> user( 'staff' ) ;

        if ( ! $user ) {
            return response( ) -> json( [
                'status' => ['message' => 'Unauthenticated.' , 'check' => false] ,
            ], Response::HTTP_UNAUTHORIZED ) ;
        }

        // Owner bypasses all permission checks
        if ( $user -> hasRole( 'Owner' ) ) {
            return $next( $request ) ;
        }

        foreach ( $permissions as $permission ) {
            if ( ! $user -> hasPermissionTo( $permission ) ) {
                return response( ) -> json( [
                    'status' => ['message' => 'You do not have permission to perform this action.' , 'check' => false] ,
                    'required_permission' => $permission ,
                ], Response::HTTP_FORBIDDEN ) ;
            }
        }

        return $next( $request ) ;
    }
}
