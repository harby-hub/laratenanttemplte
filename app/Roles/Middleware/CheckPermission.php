<?php

namespace App\Roles\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission {
    use \App\Core\Helpers\Result ;

    public function handle( Request $request , Closure $next , string ...$permissions ) : Response {
        $user = $request -> user( 'staff' ) ;

        throw_if( ! $user , $this -> Unauthenticated( ) ) ;

        // Owner bypasses all permission checks
        if ( $user -> hasRole( 'Owner' ) ) {
            return $next( $request ) ;
        }

        foreach ( $permissions as $permission ) {
            if ( ! $user -> hasPermissionTo( $permission ) ) {
                return $this -> Errors( 'You do not have permission to perform this action.', false , Response::HTTP_FORBIDDEN , [
                    'required_permission' => $permission ,
                ] ) ;
            }
        }

        return $next( $request ) ;
    }
}
