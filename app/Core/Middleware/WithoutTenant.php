<?php

namespace App\Core\Middleware;

class WithoutTenant {
    public function handle( \Illuminate\Http\Request $request , \Closure $next ) {
        if ( ! is_null( tenant( ) ) ) {
            throw new \Exception( 'you cant make this request under tenant route' ) ;
        }
        return $next( $request ) ;
    }
}
