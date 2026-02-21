<?php

namespace App\Core\Middleware;

class ML {
    use \App\Core\Helpers\Result;
    public function handle( \Illuminate\Http\Request $request , \Closure $next ) {
        if ( ! \Illuminate\Support\Facades\Hash::check( config( 'auth.X-Velents-Authorization-value' ), $request -> header( 'X-Velents-Ml-Authorization' ) ) ) {
            throw $this->Unauthenticated();
        }
        return $next( $request ) ;
    }
}
