<?php

namespace App\Core\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter as RateLimiterFacade;
use Symfony\Component\HttpFoundation\Response;

class RateLimiter {
    use \App\Core\Helpers\Result;

    /**
     * Handle rate limiting for a request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string $key - Rate limiter key identifier
     * @param int $attempts - Max attempts allowed (default: 1)
     * @param int $decayMinutes - Time window in minutes (default: 60)
     */
    public function handle( Request $request , Closure $next , string $key , int $attempts = 1, int $decayMinutes = 60 ) : Response {
        $fullKey = strtr( 'classfunctionip', [
            'class' => $request -> route( ) -> getActionName( ),
            'function' => $key ,
            'ip' => ( $request -> server( 'HTTP_X_REAL_IP' ) ?? '' ) . ( $request -> server( 'HTTP_X_FORWARDED_FOR' ) ?? '' )
        ] );

        if ( RateLimiterFacade::tooManyAttempts( $fullKey , $attempts ) ) {
            $availableIn = \Carbon\CarbonInterval::seconds( RateLimiterFacade::availableIn( $fullKey ) ) -> cascade( ) -> forHumans( ) ;
            return $this -> Errors( 'Too Many Attempts. You can try in ' . $availableIn , false , \Illuminate\Http\JsonResponse::HTTP_TOO_MANY_REQUESTS ) ;
        }

        $response = $next( $request ) ;
        RateLimiterFacade::increment( $fullKey , $decayMinutes * 60 );

        return $response;
    }
}
