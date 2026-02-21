<?php

namespace App\Core\Resources;

use App\Core\Repositories\Repository;

abstract class Collection extends \Illuminate\Http\Resources\Json\ResourceCollection {
    public string $message = 'Successful.' ;
    public bool   $check = true ;
    public int    $code = \Illuminate\Http\JsonResponse::HTTP_OK ;

    public function with( \Illuminate\Http\Request $request ) {
        $with = ['status' => [
            'message' => $this -> message ,
            'check' => $this -> check   ,
            'code' => $this -> code    ,
        ]] ;
        $with[ 'can_filterd_By' ] = [] ;
        $with[ 'can_sorted_by'  ] = [] ;
        if ( ! $this -> Repository( ) instanceof \App\Core\Repositories\Repository ) {
            return $this -> with + $with ;
        }
        $with[ 'can_sorted_by'  ] = $this -> can_sorted_by ( $this -> Repository( ) -> can_sorted_by ( ) ) ;
        $with[ 'can_filterd_By' ] = $this -> can_filterd_By( $this -> Repository( ) -> can_filterd_By( ) ) ;
        if ( ! empty( $this -> Repository( ) -> can_word_search_in( ) ) ) {
            $with[ 'can_filterd_By' ] [ ] = ['key' => 'word' , 'type' => 'string[]'] ;
        }
        return $this -> with + $with ;
    }

    public function can_filterd_By( array $array ) : array {
        return collect( $array )
            -> map( function ( $array ) {
                if ( array_key_exists( 'enum', $array ) ) {
                    $array[ 'enum' ] = \App\Core\Resources\Type::collection( $array[ 'enum' ]::cases( ) ) ;
                }
                if ( array_key_exists( 'key', $array ) ) {
                    collect( \App\Core\Enums\locale::values( ) ) -> map( function ( $item ) use ( &$array ) {
                        $array[ 'name_' . $item ] = __( 'attributes.' . $array[ 'key' ], [], $item );
                    } ) ;
                    $array[ 'translated' ] = __( 'attributes.' . $array[ 'key' ], [] ) ;
                }
                return $array ;
            } )
            -> toArray( )
        ;
    }

    public function can_sorted_by( array $array ) : array {
        return collect( $array )
            -> map( function ( $key ) {
                $array[ 'key'        ] = $key ;
                collect( \App\Core\Enums\locale::values( ) ) -> map( function ( $item ) use ( &$array , $key ) {
                    $array[ 'name_' . $item ] = __( 'attributes.' . $key , [], $item );
                } ) ;
                $array[ 'translated' ] = __( 'attributes.' . $key , [] ) ;
                return $array ;
            } )
            -> toArray( )
        ;
    }

    public $Repository = null ;
    public Repository|null $RepositoryIsstance = null ;
    public function Repository( ) : Repository|null {
        if ( $this -> RepositoryIsstance instanceof \App\Core\Repositories\Repository ) {
            return $this -> RepositoryIsstance ;
        } else if (
            is_string    ( $this -> Repository ) and
            class_exists ( $this -> Repository ) and
            is_a         ( $this -> Repository , \App\Core\Repositories\Repository::class , true )
        ) {
            return $this -> RepositoryIsstance = $this -> Repository::instance( ) ;
        } else {
            return $this -> Repository = null ;
        }
        return null ;
    }
}
