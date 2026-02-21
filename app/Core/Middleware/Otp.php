<?php

namespace App\Core\Middleware;

use App\Auth\Enums\OtpPurpose;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class Otp {
    static public ?OtpPurpose $for = null ;

    public function __construct( public \App\Auth\Repositories\Auth $Auth ) {
    }

    public function handle( Request $Request , \Closure $next , string $for ) {
        static::$for = OtpPurpose::from( $for ) ;
        $this -> Auth -> VerifyOtp( $Request -> input( 'email', $Request -> input( 'phone' ) ), $Request -> input( 'otp' ), [static::$for] ) ;
        $response = $next( $Request ) ;
        return $response ;
    }
    public function terminate( Request $Request , Response | JsonResponse $response ) {
        if ( $response -> isSuccessful( ) && static::$for ) {
            $this -> Auth -> forgetOtp( static::$for , $Request -> input( 'email', $Request -> input( 'phone' ) ) ) ;
        }
    }
}
