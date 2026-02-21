<?php

namespace App\Core\Middleware;

use Illuminate\Support\Str;

class AddHeadersMiddleware {
    public function handle( \Illuminate\Http\Request $request , \Closure $next ) {
        $request -> merge( ['request_id' => $request -> input( 'request_id', $request -> headers -> get( 'X-Request-ID', Str::random( 20 ) . Str::uuid( ) ) )] ) ;
        $response = $next( $request ) ;
        return $response ;
    }
}
