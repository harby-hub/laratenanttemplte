<?php

namespace App\Core\Support;

use Illuminate\Http\Client\Response;

abstract class JobRequest extends Job {
    abstract public function webhook( ) : \App\Core\Casts\webhook ;

    public function html( ) : \App\Core\Support\PendingRequest {
        return \App\Core\Support\PendingRequest::instance( ) ;
    }

    public function handle( ) : void {
        if ( ! is_null( $this -> webhook( ) -> link ) and ! empty( $this -> webhook( ) -> link ) ) {
            $this -> response( $this -> html( ) -> withHeaders( $this -> withHeaders( ) ) -> post( $this -> webhook( ) -> link , $this -> withBody( ) ) ) ;
        }
    }

    public function baseHeaders( ) : array {
        return ['X-Velents-Authorization' => config( 'auth.X-Velents-Authorization' )] ;
    }

    public function withHeaders( ) : array {
        return collect( [] )
            -> merge( $this -> webhook( ) -> headers )
            -> merge( $this -> baseHeaders( ) )
            -> when( method_exists( $this , 'headers' ), fn ( $collect ) => $collect -> merge( $this -> { 'headers' }( ) ) )
            -> toArray( )
        ;
    }

    public function withBody( ) : array {
        return collect( [] )
            -> merge( $this -> webhook( ) -> body )
            -> when( method_exists( $this , 'body' ), fn ( $collect ) => $collect -> merge( $this -> { 'body' }( ) ) )
            -> toArray( )
        ;
    }

    public function response( Response $response ) : Response {
        return $response ;
    }
}
