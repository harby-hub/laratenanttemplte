<?php

namespace App\Core\Middleware;

use Illuminate\Support\Str;

class Plugins {
    use \App\Core\Helpers\InitTenant ;
    use \App\Core\Helpers\logger ;
    use \App\Core\Helpers\Result;

    public function handle( \Illuminate\Http\Request $request , \Closure $next ) {
        $Authorization = $request -> header( 'Authorization' ) ;
        if ( is_null( $Authorization ) ) {
            throw $this->Unauthenticated();
        }
        $token = $this -> resolve_public_id( Str::after( $request -> header( 'Authorization' ), 'Bearer ' ) ) ;
        tenancy( ) -> initialize( $token[ 'tenant' ] ) ;
        $request -> headers -> set( 'Authorization', 'Bearer ' . $token[ 'column' ], true ) ;
        \Laravel\Sanctum\Sanctum::getAccessTokenFromRequestUsing( fn ( $request ) => $token[ 'column' ] );
        return $next( $request ) ;
    }
}
