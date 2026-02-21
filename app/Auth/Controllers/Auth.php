<?php

namespace App\Auth\Controllers;

use App\Auth\Enums\OtpPurpose;
use App\Auth\Requests\login;
use App\Auth\Requests\registration;
use App\Auth\Requests\ResetPassword;
use App\Auth\Requests\SendOtp;
use App\Auth\Requests\Update;
use App\Auth\Resources\Auth\token;

class Auth extends \App\Core\Controllers\Controller {
    public function __construct( public \App\Auth\Repositories\Auth $repo ) {
    }

    public function registration( registration $Request ) {
        try {
            return token::make( $this -> repo -> registration( $Request -> validated( ) ) + ['tenant' => tenant( )] ) ;
        } catch( \Throwable $Throwable ) {
            return $this -> Errors( $Throwable -> getMessage( ), code : \Illuminate\Http\JsonResponse::HTTP_UNAUTHORIZED , array : $Throwable -> getTrace( ) ) ;
        }
    }

    public function login( login $Request ) {
        try {
            return token::make( $this -> repo -> login( $Request -> validated( ) ) + ['tenant' => tenant( )] ) ;
        } catch( \Throwable $Throwable ) {
            return $this -> Errors( $Throwable -> getMessage( ), code : \Illuminate\Http\JsonResponse::HTTP_UNAUTHORIZED , array : $Throwable -> getTrace( ) ) ;
        }
    }

    public function SendOtp( SendOtp $Request ) {
        $identifier = $Request -> validated( 'email' ) ?? $Request -> validated( 'phone' ) ;
        $this -> repo -> SendOtp( OtpPurpose::from( $Request -> validated( 'for' ) ), $identifier ) ;
        return $this -> Successful( ['data' => $Request -> validated( )] ) ;
    }

    public function VerifyOtp( \App\Auth\Requests\VerifyOtp $Request ) {
        $this -> repo -> VerifyOtp( $Request -> validated( 'email', $Request -> validated( 'phone' ) ), $Request -> validated( 'otp' ), [OtpPurpose::registration , OtpPurpose::login] ) ;
        return $this -> ok( ) ;
    }

    public function GetTenants( \Illuminate\Http\Request $Request ) {
        return \App\Core\Resources\Tenant\Collection::make( $this -> repo -> query( $Request -> all( ) ) -> paginate( $Request -> input( 'first', 15 ) ) ) ;
    }

    public function me( \Illuminate\Http\Request $Request ) {
        try {
            return \App\Management\Resources\Staff\Resource::make( $Request -> user( ) -> load( 'roles.permissions' ) ) ;
        } catch( \Throwable $Throwable ) {
            return $this -> Errors( $Throwable -> getMessage( ), code : \Illuminate\Http\JsonResponse::HTTP_UNAUTHORIZED ) ;
        }
    }

    public function update( Update $Request ) {
        try {
            $Request -> user( ) -> update( $Request -> validated( ) ) ;
            return \App\Management\Resources\Staff\Resource::make( $Request -> user( ) -> load( 'roles.permissions' ) ) ;
        } catch( \Throwable $Throwable ) {
            return $this -> Errors( $Throwable -> getMessage( ), code : \Illuminate\Http\JsonResponse::HTTP_UNAUTHORIZED ) ;
        }
    }

    public function resetPassword( ResetPassword $Request ) {
        try {
            $this -> repo -> resetPassword( $Request -> validated( ) ) ;
            return $this -> Successful( ['message' => __('messages.success.password_reset')] ) ;
        } catch( \Throwable $Throwable ) {
            return $this -> Errors( $Throwable -> getMessage( ), code : \Illuminate\Http\JsonResponse::HTTP_BAD_REQUEST ) ;
        }
    }
}
