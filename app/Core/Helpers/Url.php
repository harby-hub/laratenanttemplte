<?php

namespace App\Core\Helpers;

use Illuminate\Support\Facades\URL as baseURL;

trait Url {
    public function Url_url( string $schema = 'http://', string $domin = 'home', string $path = 'path' ) : string {
        return strtr( 'schemadominpath', [
            'schema' => $schema ,
            'domin' => $domin  ,
            'path' => $path
        ] ) ;
    }

    public function Url_route( \BackedEnum|string $name = 'home', array $parameters = [], \DateTimeInterface|\DateInterval|int|null $expiration = null , string|null $domin = null , string $schema = 'http://' ) : string {
        return $this -> Url_url(
            domin : $domin ?? config( 'app.url' ),
            path  : is_null( $expiration ) ? baseURL::route( $name , $parameters , false ) : baseURL::temporarySignedRoute( $name , $expiration , $parameters , false ),
            schema : $schema
        ) ;
    }

    public function Url_webHook( \BackedEnum|string $name = 'home', array $parameters = [], \DateTimeInterface|\DateInterval|int|null $expiration = null , string|null $domin = null , string $schema = 'http://' ) : string {
        return $this -> Url_route( name : 'Webhook.' . $name , parameters : $parameters , expiration : $expiration , domin : app( ) -> isLocal( ) ? env( 'WEBHOOK_URL' ) : $domin , schema : $schema ) ;
    }

    public function Url_webHookNetwork( \BackedEnum|string $name = 'home', array $parameters = [], \DateTimeInterface|\DateInterval|int|null $expiration = null ) : string {
        return $this -> Url_webHook( name :            $name , parameters : $parameters , expiration : $expiration , domin : config( 'app.url_network' ) ) ;
    }
}
