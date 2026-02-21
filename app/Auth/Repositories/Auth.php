<?php

namespace App\Auth\Repositories;

use App\Auth\Enums\AuthType;
use App\Auth\Enums\OtpPurpose;
use App\Core\Models\User;
use App\Management\Models\Staff as ModelSaff;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class Auth extends \App\Core\Repositories\Repository {
    use \App\Core\Helpers\Result;
    const client_name = 'token' ;
    const client_provider = 'staff' ;

    public \Illuminate\Contracts\Cache\Repository $Cache ;

    public function __construct( ) {
        $this -> Cache = \Illuminate\Support\Facades\Cache::store( ) ;
    }

    public function BaseQuery( ) : Builder {
        return ModelSaff::query( ) ;
    }

    public function getPassportClient( ) : \Laravel\Passport\Client {
        $Query = \Laravel\Passport\Client :: where( 'name', static::client_name ) -> where( 'provider', static::client_provider ) ;
        if ( $Query -> doesntExist( ) ) {
            ( new \Laravel\Passport\ClientRepository( ) ) -> createPasswordGrantClient( Auth::client_name , Auth::client_provider ) ;
        }
        $Client = $Query -> first( ) ;
        if ( ! empty( $Client -> secret ) ) {
            $Client -> update( ['secret' => null] ) ;
        }
        return $Client ;
    }

    public function getTokenAndRefreshToken( string $username , string $password ) : array {
        $responce = app( ) -> handle ( \Illuminate\Http\Request::create( $this -> Url_route( domin : config( 'app.url' ), name : 'passport.token' ), 'post', [
            'grant_type' => 'password'      ,
            'password' => $password       ,
            'username' => $username       ,
            'client_id' => $this -> getPassportClient( ) -> id
        ], [], [], ['HTTP_x_tenant' => tenant( ) -> id] ) ) ;
        return match ( $responce -> getStatusCode( ) ) {
            200 => json_decode( $responce -> getContent( ), true ) ,
            default => [
                'error' => 'invalid_grant',
                'error_description' => 'The user credentials were incorrect.'
            ]
        } ;
    }

    public function SendOtp( OtpPurpose $for , string $email_or_phone ) : void {
        $this -> Cache -> put( $this -> otpstrtr( $for , $email_or_phone ), $otp = rand( 100000, 999999 ) . '', now( ) -> addMinutes( 10 ) ) ;
        $this -> log( 'sendotp', [$email_or_phone , $otp] ) ;
        dispatch( new \App\Core\Jobs\SendOtp( $email_or_phone , $otp , app()->getLocale() ) ) ;
    }

    public function VerifyOtp( string $email_or_phone , string $otp , array $fors ) : true {
        foreach ( $fors as $for ) {
            if ( $cachedOtp = $this -> Cache -> get( $this -> otpstrtr( $for , $email_or_phone ) ) and $cachedOtp == $otp ) {
                return true ;
            }
        }
        throw \Illuminate\Validation\ValidationException::withMessages( ['otp' => 'OTP is not vaild'] ) ;
        // throw \Illuminate\Validation\ValidationException::withMessages( [ 'otp' => 'OTP not found or not matched or expired or for other reason' ] ) ;
    }

    public function forgetOtp( OtpPurpose $for , string $email_or_phone ) : void {
        $this -> Cache -> forget( $this -> otpstrtr( $for , $email_or_phone ) );
    }

    public function otpstrtr( OtpPurpose $for , string $key ) : string {
        return strtr( 'otp_for_key', ['for' => $for->value , 'key' => $key] ) ;
    }

    public function makeAuthReturn( string $email , \App\Core\Repositories\Repository $Repo ) : User {
        $Auth = $Repo -> Query( ['email' => $email] ) -> first( ) ;
        $updates = ['last_active_at' => now( )] ;
        $Auth -> update( $updates ) ;
        return $Auth ;
    }

    public function selectRepo( AuthType $type = AuthType::staff ) : \App\Core\Repositories\Repository {
        return match ( $type ) {
            AuthType::staff => \App\Management\Repositories\Staff::instance( )
        } ;
    }

    public function registration( array $data ) {
        $staff = $this
            -> selectRepo( AuthType::tryFrom( $data[ 'auth_type' ] ) )
            -> BaseQuery( ) -> create( [
                'email' => $data[ 'email' ] ,
                'phone' => $data[ 'phone' ] ,
                'password' => Hash::make( $data[ 'password' ] ) ,
                'name' => $data[ 'name' ] ,
                'last_active_at' => now( )
            ] )
        ;

        $staff -> assignRole( 'Owner' ) ;

        return [
            'auth' => $staff ,
            'token' => $this -> getTokenAndRefreshToken( $data[ 'email' ], $data[ 'password' ] )
        ] ;
    }

    public function login( array $data ) {
        $token = $this -> getTokenAndRefreshToken( $data[ 'email' ], $data[ 'password' ] ) ;
        if ( \Illuminate\Support\Arr::has( $token , 'error' ) ) {
            throw $this->Unauthenticated();
        }
        $Repo = $this -> selectRepo( AuthType::tryFrom( $data[ 'auth_type' ] ) ) ;
        return [
            'auth' => $this -> makeAuthReturn( $data[ 'email' ], $Repo ) ,
            'token' => $token
        ] ;
    }

    public function resetPassword( array $data ) : bool {
        $Repo = $this -> selectRepo( AuthType::tryFrom( $data[ 'auth_type' ] ) ) ;
        $User = $Repo -> Query( ['email' => $data[ 'email' ]] ) -> firstOrFail( ) ;
        $User -> update( ['password' => Hash::make( $data[ 'password' ] )] ) ;
        return true ;
    }
}
