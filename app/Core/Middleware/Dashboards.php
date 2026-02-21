<?php

namespace App\Core\Middleware;

class Dashboards {
    public function handle( \Illuminate\Http\Request $request , \Closure $next ) {
        throw_if( ! in_array( $request -> route( ) -> getName( ), $request -> user( ) ?-> routes ?-> toArray( ) ), \Illuminate\Validation\ValidationException::withMessages( ['dashboard' => 'this dashboard has no authority to request this route.'] ) ) ;
        return $next( $request ) ;
    }
}
