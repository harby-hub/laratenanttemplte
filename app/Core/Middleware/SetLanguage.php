<?php

namespace App\Core\Middleware;

class SetLanguage {
    public function handle( \Illuminate\Http\Request $request , \Closure $next ) {
        if ( $request -> hasHeader( 'Accept-Language' ) ) {
            app( ) -> setLocale( in_array( $request -> header( 'Accept-Language' ), config( 'app.available_locales' ) ) ? $request -> header( 'Accept-Language' ) : config( 'app.fallback_locale' ) ) ;
        }
        return $next( $request ) ;
    }
}
