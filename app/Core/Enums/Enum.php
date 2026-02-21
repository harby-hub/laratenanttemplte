<?php

namespace App\Core\Enums;

trait Enum {
    public function toArray( ) : array {
        return [$this -> name => $this -> value] ;
    }

    static public function All( ) : array {
        return array_merge_recursive( ... array_map( fn ( $item ) => $item -> toArray( ), Self::cases ( ) ) ) ;
    }

    static public function values( ) : array {
        return array_values( Self::All( ) ) ;
    }

    public static function is( String $String ) : Bool {
        return ! is_null( Self::tryby( $String ) ) or ! is_null( Self::tryFrom( $String ) ) ;
    }

    public static function by( String $Name ) : Self {
        foreach ( self::cases( ) as $Status ) {
            if ( $Name === $Status -> name ) {
                return $Status ;
            }
        }
        throw new \ValueError( $Name . ' is not a valid backing value for enum ' . self::class );
    }

    public static function tryby( String | null $Name = null ) : ? Self {
        try {
            return Self::by( $Name );
        } catch ( \ValueError $Error ) {
            return null ;
        }
    }
}
