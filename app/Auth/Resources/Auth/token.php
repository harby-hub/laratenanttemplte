<?php

namespace App\Auth\Resources\Auth;

class token extends \App\Core\Resources\JsonResource {
    public function toArray( $request ) {
        return [
            'token' => $this -> when( array_key_exists( 'token', $this -> resource ), fn ( ) => $this -> resource[ 'token'  ], null ) ,
            'tenant' => $this -> when( array_key_exists( 'tenant', $this -> resource ), fn ( ) => \App\Core\Resources\Tenant\Resource      :: make( $this -> resource[ 'tenant' ] ), null ) ,
            'auth' => $this -> when( array_key_exists( 'auth', $this -> resource ), fn ( ) => \App\Management\Resources\Staff\Resource :: make( $this -> resource[ 'auth'  ] ), null ) ,
        ];
    }
}
