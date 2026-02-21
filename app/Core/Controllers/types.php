<?php

namespace App\Core\Controllers;

use App\Core\Enums\locale;
use App\Core\Enums\TokenAbilities;
use App\Core\Resources\Type as TypeResources ;
use Illuminate\Http\JsonResponse;

class types extends Controller {
    public string $prefix = '_enum' ;

    public function __invoke( string $type ) : JsonResponse {
        return match ( true ) {
            method_exists( static::class , $type ) => $this ->   $type                    ( ) ,
            method_exists( static::class , $type . $this -> prefix ) => $this -> { $type . $this -> prefix }( ) ,
            default => $this -> ok( )
        } ;
    }

    public function all( ) : JsonResponse {
        return $this -> Successful( ['data' =>
            collect   ( get_class_methods( static::class ) )
            -> filter ( fn ( $fun ) => \Illuminate\Support\Str::endsWith( $fun , $this -> prefix ) )
            -> map    ( fn ( $type ) => [$type => $this -> $type( ) -> original [ 'data' ] [ substr( $type , 0, - strlen( $this -> prefix ) ) ]] )
            -> collapseWithKeys( )
            -> toArray( )
        ] ) ;
    }

    public function locale_enum( ) : JsonResponse {
        return $this -> Successful( ['data' => ['locale' => TypeResources::collection( locale::cases( ) )]] ) ;
    }

    public function token_abilities_enum( ) : JsonResponse {
        return $this -> Successful( ['data' => ['token_abilities' => TypeResources::collection( TokenAbilities::cases( ) )]] ) ;
    }
}
